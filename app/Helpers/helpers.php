<?php

use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/*
 * Upload File(base64)To Akoneya Media
 */

if (!function_exists('base64ImageUploadToAkoneyaMedia')) {
    function base64ImageUploadToAkoneyaMedia($base64String, $directoryName)
    {
        $file = base64_decode($base64String);
        $fileExtension = '.png';
        $fileName = time().Str::random(6).$fileExtension;
        $mediaPath = $directoryName.'/'.$fileName;
        if (Storage::disk('akoneya')->put($mediaPath, $file)) {
            return $mediaPath;
        }

        return null;
    }
}

/*
 * Delete File From Akoneya Media
 */
if (!function_exists('deleteFileFromAkoneyaMedia')) {
    function deleteFileFromAkoneyaMedia($filePath)
    {
        Storage::delete($filePath);
    }
}

/*
 * Get File URL from Akoneya Medai
 */
if (!function_exists('getFileUrlFromAkoneyaMedia')) {
    function getFileUrlFromAkoneyaMedia($filePath)
    {
        $fileUrl = Storage::url($filePath);

        return $fileUrl;
    }
}
/*
* Check Request Auth User Id
*
*/

if (!function_exists('check_auth_user_id')) {
    function check_auth_user_id($authUserId, $passedId)
    {
        return $authUserId == $passedId;
    }
}

if (!function_exists('strTo24hrFormat')) {
    function strTo24hrFormat($value)
    {
        return date('Y-m-d H:i:s', strtotime($value));
    }
}

/*
 * Upload File To Akoneya Media
 */
if (!function_exists('fileUploadToAkoneyaMedia')) {
    function fileUploadToAkoneyaMedia($file, $directoryName)
    {
        $fileExtension = $file->getClientOriginalExtension();

        $fileName = time().Str::random(6).'.'.$fileExtension;

        $filePath = $directoryName.'/'.$fileName;

        if (Storage::put($filePath, file_get_contents($file->getRealPath()))) {
            return $filePath;
        }

        return null;
    }
}

function toEncryptToken($token)
{
    if (!defined('AES_256_CBC')) {
        define('AES_256_CBC', 'aes-256-cbc');
    }

    $encryption_key = Config::get('services.tokensecurity.encryptionKey');

    $iv = Config::get('services.tokensecurity.ivKey');

    $encrypted = openssl_encrypt($token, AES_256_CBC, $encryption_key, 0, $iv);

    $decryptedToken = openssl_decrypt($encrypted, AES_256_CBC, $encryption_key, 0, $iv);

    // return $decryptedToken;
    return $encrypted;
}

if (!function_exists('changeLanguage')) {
    function changeLanguage($request, $en, $mm, $zh)
    {
        $headerLanguage = $request->header('Content-Language');

        if ($headerLanguage == 'mm' && $mm != null) {
            $lang = $mm;
        } elseif ($headerLanguage == 'zh' && $zh != null) {
            $lang = $zh;
        } else {
            $lang = $en;
        }

        return $lang;
    }
}

if (!function_exists('getPlumbingServicePointDiscount')) {
    function getPlumbingServicePointDiscount($point)
    {
        return $point * config('point.plumbingService.price_per_point');
    }
}
