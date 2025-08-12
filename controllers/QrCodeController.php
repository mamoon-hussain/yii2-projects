<?php
namespace app\controllers;

use app\models\Link;
use app\models\UrlForm;
use Yii;
use yii\web\Controller;
use Endroid\QrCode\Builder\Builder;
use yii\web\Response;

class QrCodeController extends Controller
{

    public function actionIndex()
    {
        $model = new UrlForm();

        return $this->render('index', [
            'model' => $model,
        ]);
    }


    public function actionCreateShortUrl()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $ip = Yii::$app->params['baseIp'];
        $model = new UrlForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            // تحقق توفر الرابط
            if (!$model->checkUrlAvailability($model->original_url)) {
                return ['error' => 'الرابط غير متاح.'];
            }

            // هل الرابط موجود سابقاً؟
            $link = Link::findOne(['original_url' => $model->original_url]);

            if (!$link) {
                // إنشاء رمز قصير جديد
                $shortCode = substr(md5(uniqid(rand(), true)), 0, 6);

                $link = new Link();
                $link->original_url = $model->original_url;
                $link->short_code = $shortCode;
                $link->created_at = date('Y-m-d H:i:s');
                $link->visit_count = 0;

                // تحديد مسار حفظ صورة QR
                $qrPath = Yii::getAlias('@webroot/uploads/qr/');
                if (!is_dir($qrPath)) {
                    mkdir($qrPath, 0777, true);
                }
                $qrFileName = $shortCode . '.png';
                $qrFullPath = $qrPath . $qrFileName;



                // توليد QR Code باستخدام Builder
                $result = Builder::create()
                    ->data("http://{$ip}/url_qrcode/web/r/" . $shortCode)
                    ->size(200)
                    ->build();

                // حفظ الصورة في المسار المحدد
                $result->saveToFile($qrFullPath);

                // حفظ مسار الصورة في قاعدة البيانات (نستخدم المسار النسبي للويب)
                $link->qr_image = '/uploads/qr/' . $qrFileName;

                if (!$link->save()) {
                    return ['error' => 'حدث خطأ أثناء حفظ الرابط.'];
                }
            }


            // الرابط المختصر الكامل
            $shortUrl = "http://{$ip}/url_qrcode/web/r/" . $link->short_code;

            return [
                'shortUrl' => $shortUrl,
                'qrCodeUrl' => $link->qr_image,
            ];

        } else {
            return ['error' => 'الرابط غير صالح.'];
        }
    }

//    private function checkUrlAvailability($url)
//    {
//        $headers = @get_headers($url);
//        if ($headers) {
//            // فقط للعرض - تحذف بعدين
//            var_dump($headers);
//            exit();
//        }
//        return $headers && strpos($headers[0], '200') !== false;
//    }


    public function actionRedirect($code)
    {
        $link = Link::findOne(['short_code' => $code]);
        if ($link) {
            $link->visit_count += 1;
            $link->visit_count++;
            $link->last_visited_at = date('Y-m-d H:i:s');
            $link->last_visited_ip = Yii::$app->request->userIP;

            $link->save(false);

            return $this->redirect($link->original_url);
        }

        throw new \yii\web\NotFoundHttpException('الرابط المختصر غير موجود.');
    }
}