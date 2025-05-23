<?php

namespace App\Services\PaymentGateway\HBL;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Jose\Component\Checker\AlgorithmChecker;
use Jose\Component\Checker\AudienceChecker;
use Jose\Component\Checker\ClaimCheckerManager;
use Jose\Component\Checker\ExpirationTimeChecker;
use Jose\Component\Checker\HeaderCheckerManager;
use Jose\Component\Checker\InvalidClaimException;
use Jose\Component\Checker\IssuerChecker;
use Jose\Component\Checker\MissingMandatoryClaimException;
use Jose\Component\Checker\NotBeforeChecker;
use Jose\Component\Core\AlgorithmManager;
use Jose\Component\Core\JWK;
use Jose\Component\Encryption\Algorithm\ContentEncryption\A128CBCHS256;
use Jose\Component\Encryption\Algorithm\KeyEncryption\RSAOAEP;
use Jose\Component\Encryption\Compression\CompressionMethodManager;
use Jose\Component\Encryption\JWEBuilder;
use Jose\Component\Encryption\JWEDecrypter;
use Jose\Component\Encryption\JWELoader;
use Jose\Component\Encryption\JWETokenSupport;
use Jose\Component\Encryption\Serializer\CompactSerializer as JWECompactSerializer;
use Jose\Component\Encryption\Serializer\JWESerializerManager;
use Jose\Component\KeyManagement\JWKFactory;
use Jose\Component\Signature\Algorithm\PS256;
use Jose\Component\Signature\JWSBuilder;
use Jose\Component\Signature\JWSLoader;
use Jose\Component\Signature\JWSTokenSupport;
use Jose\Component\Signature\JWSVerifier;
use Jose\Component\Signature\Serializer\CompactSerializer as JWSCompactSerializer;
use Jose\Component\Signature\Serializer\JWSSerializerManager;
use App\Services\PaymentGateway\HBL\ContentEncryptionAlgorithmChecker;
use Illuminate\Support\Facades\Config;
use Psr\Http\Message\RequestInterface;
use App\Services\PaymentGateway\HBL\SecurityData;

abstract class ActionRequest
{
    private string $paymentEndpoint;

    protected Client $client;

    private JWSCompactSerializer $jwsCompactSerializer;
    private JWSBuilder $jwsBuilder;
    private JWSLoader $jwsLoader;
    private ClaimCheckerManager $claimCheckerManager;

    private JWECompactSerializer $jweCompactSerializer;
    private JWEBuilder $jweBuilder;
    private JWELoader $jweLoader;

    public function __construct()
    {

        $this->paymentEndpoint = Config::get('travel-sass.himalayan_bank_checkout_url', 'https://core.demo-paco.2c2p.com/');

        $handler = HandlerStack::create();

        // remove the middleware
        $handler->push(Middleware::mapRequest(function (RequestInterface $request) {
            return $request->withoutHeader('User-Agent');
        }));

        $this->client = new Client([
            'base_uri' => $this->paymentEndpoint,
            'handler' => $handler
        ]);

        $this->jwsCompactSerializer = new JWSCompactSerializer();
        $this->jwsBuilder = new JWSBuilder(
			new AlgorithmManager(
				array(
					new PS256(),
				)
			)
        );

        $this->jwsLoader = new JWSLoader(
			new JWSSerializerManager(
				array(
					new JWSCompactSerializer(),
				)
			),
            new JWSVerifier(
				new AlgorithmManager(
					array(
						new PS256(),
					)
				)
			),
			new HeaderCheckerManager(
				array(
					new AlgorithmChecker(
						array( SecurityData::$JWSAlgorithm ),
						true
					),
				),
				array(
					new JWSTokenSupport(),
				)
			),
        );

        $this->claimCheckerManager  = new ClaimCheckerManager(
			array(
				new NotBeforeChecker(),
				new ExpirationTimeChecker(),
				new AudienceChecker( SecurityData::$AccessToken ),
				new IssuerChecker( array( 'PacoIssuer' ) ),
			)
		);

        $this->jweCompactSerializer = new JWECompactSerializer();
        $this->jweBuilder           = new JWEBuilder(
			new AlgorithmManager(
				array(
					new RSAOAEP(),
				)
			),
			new AlgorithmManager(
				array(
					new A128CBCHS256(),
				)
			),
			new CompressionMethodManager(
				array()
			)
		);
        $this->jweLoader            = new JWELoader(
			new JWESerializerManager(
				array(
					new JWECompactSerializer(),
				)
			),
			new JWEDecrypter(
				new AlgorithmManager(
					array(
						new RSAOAEP(),
					)
				),
				new AlgorithmManager(
					array(
						new A128CBCHS256(),
					)
				),
				new CompressionMethodManager(
					array(),
				)
			),
			new HeaderCheckerManager(
				array(
					new AlgorithmChecker(
						array( SecurityData::$JWEAlgorithm ),
						true
					),
					new ContentEncryptionAlgorithmChecker(
						array( SecurityData::$JWEEncrptionAlgorithm ),
						true
					),
				),
				array(
					new JWETokenSupport(),
				)
			)
		);
    }

    /**
     * Creates a JWK Private Key from PKCS#8 Encoded Private Key
     *
     * @param string $key
     * @param string|null $password
     * @param array $additional_values
     * @return JWK
     */
    protected function GetPrivateKey(string $key, ?string $password = null, array $additional_values = []): JWK
    {
        if (!str_contains($key, '-----BEGIN')) {
            $key = "-----BEGIN RSA PRIVATE KEY-----\n" . trim(chunk_split($key, 64, "\n")) . "-----END RSA PRIVATE KEY-----";
        }
        return JWKFactory::createFromKey($key, $password, $additional_values);
    }

    /**
     * Creates a JWK Public Key from PKCS#8 Encoded Public Key
     *
     * @param string $key
     * @param string|null $password
     * @param array $additional_values
     * @return JWK
     */
    protected function GetPublicKey(string $key, ?string $password = null, array $additional_values = []): JWK
    {
        if (!str_contains($key, '-----BEGIN')) {
            $key = "-----BEGIN PUBLIC KEY-----\n" . trim(chunk_split($key, 64, "\n")) . "\n-----END PUBLIC KEY-----";
        }
        return JWKFactory::createFromKey($key, $password, $additional_values);
    }

    /**
     * Creates an encrypted JOSE Token from given payload
     *
     * @param string $payload
     * @param JWK $signingKey
     * @param JWK $encryptingKey
     * @return string
     */
    protected function EncryptPayload(string $payload, JWK $signingKey, JWK $encryptingKey): string
    {
        //used third-party php jwt framework : https://github.com/web-token/jwt-framework
        $jws = $this->jwsBuilder
			->create()
			->withPayload( $payload )
			->addSignature(
				$signingKey,
				array(
					'alg' => SecurityData::$JWSAlgorithm,
					'typ' => SecurityData::$TokenType,
				)
			)
			->build();


        //used third-party php jwt framework : https://github.com/web-token/jwt-framework
        $jwe = $this->jweBuilder
			->create()
			->withPayload( $this->jwsCompactSerializer->serialize( $jws ) )
			->withSharedProtectedHeader(
				array(
					'alg' => SecurityData::$JWEAlgorithm,
					'enc' => SecurityData::$JWEEncrptionAlgorithm,
					'kid' => SecurityData::$EncryptionKeyId,
					'typ' => SecurityData::$TokenType,
				)
			)
			->addRecipient( $encryptingKey )
			->build();

        return $this->jweCompactSerializer->serialize($jwe, 0);
    }

    /**
     * Decrypts a JOSE Token and returns plain text payload
     *
     * @param string $token
     * @param JWK $decryptingKey
     * @param JWK $signatureVerificationKey
     * @return string
     * @throws InvalidClaimException
     * @throws MissingMandatoryClaimException
     * @throws Exception
     */
    protected function DecryptToken(string $token, JWK $decryptingKey, JWK $signatureVerificationKey): string
    {
        $jwe = $this->jweLoader->loadAndDecryptWithKey($token, $decryptingKey, $recipient);
        $jws = $this->jwsLoader->loadAndVerifyWithKey($jwe->getPayload(), $signatureVerificationKey, $signature);
        $token = $jws->getPayload();
        $claims = json_decode($token, true);
        $this->claimCheckerManager->check($claims);
        return $token;
    }

    /**
     * Creates a GUID
     *
     * @return string
     */
    protected function Guid(): string
    {
        if (function_exists('com_create_guid')) {
            return com_create_guid();
        } else {
            $charId = strtoupper(md5(uniqid(rand(), true)));
            $hyphen = chr(45); // "-"
            $guid = substr($charId, 0, 8) . $hyphen
                . substr($charId, 8, 4) . $hyphen
                . substr($charId, 12, 4) . $hyphen
                . substr($charId, 16, 4) . $hyphen
                . substr($charId, 20, 12);
            return strtolower($guid);
        }
    }
}
