<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "link".
 *
 * @property int $id
 * @property string $original_url
 * @property string $short_code
 * @property string|null $qr_image
 * @property string $created_at
 * @property int $visit_count
 * @property string|null $last_visited_at
 * @property string|null $last_visited_ip
 * @property int $is_active
 */
class Link extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'link';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['qr_image', 'last_visited_at', 'last_visited_ip'], 'default', 'value' => null],
            [['visit_count'], 'default', 'value' => 0],
            [['is_active'], 'default', 'value' => 1],
            [['original_url', 'short_code'], 'required'],
            [['original_url'], 'string'],
            [['created_at', 'last_visited_at'], 'safe'],
            [['visit_count', 'is_active'], 'integer'],
            [['short_code'], 'string', 'max' => 10],
            [['qr_image'], 'string', 'max' => 255],
            [['last_visited_ip'], 'string', 'max' => 45],
            [['short_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'original_url' => 'Original Url',
            'short_code' => 'Short Code',
            'qr_image' => 'Qr Image',
            'created_at' => 'Created At',
            'visit_count' => 'Visit Count',
            'last_visited_at' => 'Last Visited At',
            'last_visited_ip' => 'Last Visited Ip',
            'is_active' => 'Is Active',
        ];
    }

}
