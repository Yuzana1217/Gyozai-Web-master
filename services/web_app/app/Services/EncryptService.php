<?php

namespace App\Services;

class EncryptService implements EncryptServiceInterface
{

    private $encryptMethod;
    private $secretKey;
    private $secretIV;

    public function __construct()
    {
        $this->encryptMethod = config('gyozai.encrypt.method');

        $this->secretKey = hash(
            config('gyozai.encrypt.algorithm'),
            config('gyozai.encrypt.key')
        );

        $this->secretIV = substr(
            hash(
                config('gyozai.encrypt.algorithm'),
                config('gyozai.encrypt.iv')
            ),
            0,
            16
        );
    }

    /*
     * 秘密鍵でパスワードを暗号化します
     */
    public function encrypt($string)
    {
        $output = openssl_encrypt(
            $string,
            $this->encryptMethod,
            $this->secretKey,
            0,
            $this->secretIV
        );

        return base64_encode($output);
    }

    /*
     * 秘密鍵でパスワードを暗号化解除します
     */
    public function decrypt($string)
    {
        return openssl_decrypt(
            base64_decode($string),
            $this->encryptMethod,
            $this->secretKey,
            0,
            $this->secretIV
        );
    }

}
