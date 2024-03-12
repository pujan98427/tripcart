<?php

namespace App\Traits;

trait Avatarable
{
    /**
     * If the user has not configured an avatar, then it returns from ui-avatars.com.
     *
     * @param string|null $avatar
     * @return string
     */
    public function avatarable(?string $avatar): string
    {
        if (!$avatar) {
            return "https://ui-avatars.com/api/?name={$this->first_name}+{$this->last_name}&size=40&rounded=true&background=EAECF0&color=556575";
        }

        if (filter_var($avatar, FILTER_VALIDATE_URL)) {
            return $avatar;
        }

        $imagePath = public_path('storage' . DIRECTORY_SEPARATOR . 'static' . DIRECTORY_SEPARATOR . 'avatar' . DIRECTORY_SEPARATOR . $avatar);

        if (file_exists($imagePath)) {
            return "data:image/jpeg;base64," . base64_encode(file_get_contents($imagePath));
        }

        return "https://ui-avatars.com/api/?name={$this->first_name}+{$this->last_name}&size=40&rounded=true&background=EAECF0&color=556575";
    }
}
