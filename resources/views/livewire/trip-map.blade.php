<div class="">
    <h2 class="text-4xl ">{{$map['title']}}</h2>
    <div class="mt-8">
        @if($map['map_type'] === 'iframe')
            <iframe class="w-full rounded-2xl"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56516.27776868292!2d85.28493323741353!3d27.709030241459683!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0xb5137c1bf18db1ea!2sKathmandu%2044600!5e0!3m2!1sen!2snp!4v1703742953319!5m2!1sen!2snp"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
        @else
            <img class="w-full rounded-2xl" src="{{$map['map_image']}}" alt="map">
        @endif
    </div>
</div>
