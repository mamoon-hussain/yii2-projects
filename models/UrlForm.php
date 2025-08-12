<?php
namespace app\models;

use yii\base\Model;

class UrlForm extends Model
{
    public $original_url;

    public function rules()
    {
        return [
            ['original_url', 'required'],
            ['original_url', 'url', 'defaultScheme' => 'http'],
            ['original_url', 'validateUrlAvailable'],
        ];
    }

    public function validateUrlAvailable($attribute, $params)
    {
        $urlToCheck = $this->original_url;

        // أضف http:// إذا لم يكن موجودًا
        if (!preg_match('/^https?:\/\//', $urlToCheck)) {
            $urlToCheck = 'http://' . $urlToCheck;
        }

        // جرب https أولاً
        $httpsUrl = preg_replace('/^http:\/\//', 'https://', $urlToCheck);

        if ($this->checkUrlAvailability($httpsUrl)) {
            $this->original_url = $httpsUrl;
            return;
        }

        // جرب http إذا https غير متوفر
        if ($this->checkUrlAvailability($urlToCheck)) {
            $this->original_url = $urlToCheck;
            return;
        }

        // الرابط غير متوفر، سجل خطأ التحقق
        $this->addError($attribute, 'Url Not available');
    }



    public function checkUrlAvailability($url)
    {
        $headers = @get_headers($url);
        if (!$headers) return false;

        $status = $headers[0];
        if (strpos($status, '200') !== false || strpos($status, '301') !== false || strpos($status, '302') !== false) {
            return true;
        }
        return false;
    }

}
