<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "stud".
 *
 * @property int $id ID студента
 * @property string $last_name Фамилия
 * @property string $first_name Имя
 * @property string $group_name Группа
 * @property int|null $height Рост (см)
 * @property string $birth_date Дата рождения
 * @property float|null $average_score Средний балл
 * @property float|null $scholarship Стипендия
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class Stud extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stud';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['last_name', 'first_name', 'group_name', 'birth_date'], 'required'],
            [['height'], 'integer'],
            [['birth_date', 'created_at', 'updated_at'], 'safe'],
            [['average_score', 'scholarship'], 'number'],
            [['last_name', 'first_name'], 'string', 'max' => 50],
            [['group_name'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'last_name' => 'Last Name',
            'first_name' => 'First Name',
            'group_name' => 'Group Name',
            'height' => 'Height',
            'birth_date' => 'Birth Date',
            'average_score' => 'Average Score',
            'scholarship' => 'Scholarship',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
