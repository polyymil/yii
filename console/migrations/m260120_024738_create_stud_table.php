<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stud}}`.
 */
class m260120_024738_create_stud_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%stud}}', [
            'id' => $this->primaryKey()->comment('ID студента'),
            
            // Фамилия
            'last_name' => $this->string(50)->notNull()->comment('Фамилия'),
            
            // Имя
            'first_name' => $this->string(50)->notNull()->comment('Имя'),
            
            // Группа
            'group_name' => $this->string(20)->notNull()->comment('Группа'),
            
            // Рост в сантиметрах
            'height' => $this->integer()->comment('Рост (см)'),
            
            // День рождения
            'birth_date' => $this->date()->notNull()->comment('Дата рождения'),
            
            // Средний балл (от 0 до 5)
            'average_score' => $this->decimal(3, 2)->defaultValue(0.00)->comment('Средний балл'),
            
            // Стипендия
            'scholarship' => $this->decimal(10, 2)->defaultValue(0.00)->comment('Стипендия'),
            
            // Дополнительные полезные поля
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        // Создаем индексы для быстрого поиска
        $this->createIndex('idx-stud-group', '{{%stud}}', 'group_name');
        $this->createIndex('idx-stud-last_name', '{{%stud}}', 'last_name');
        $this->createIndex('idx-stud-score', '{{%stud}}', 'average_score');
        
        // Добавляем тестовые данные сразу в миграцию
        $this->insertTestData();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stud}}');
    }
    
    /**
     * Вставка тестовых данных
     */
    private function insertTestData()
    {
        $this->batchInsert('{{%stud}}', 
            ['last_name', 'first_name', 'group_name', 'height', 'birth_date', 'average_score', 'scholarship'],
            [
                // Группа ИТ-101
                ['Иванов', 'Иван', 'ИТ-101', 185, '2000-05-15', 4.5, 1500.00],
                ['Петрова', 'Мария', 'ИТ-101', 168, '2001-03-22', 4.7, 2000.00],
                ['Сидоров', 'Алексей', 'ИТ-101', 175, '1999-11-30', 3.8, 1000.00],
                
                // Группа ИТ-102
                ['Кузнецов', 'Дмитрий', 'ИТ-102', 182, '2000-07-14', 4.2, 1800.00],
                ['Смирнова', 'Екатерина', 'ИТ-102', 170, '2001-01-10', 4.9, 2500.00],
                ['Попов', 'Андрей', 'ИТ-102', 178, '2000-09-05', 3.5, 800.00],
                
                // Группа ИТ-103
                ['Васильев', 'Сергей', 'ИТ-103', 180, '1999-12-25', 4.0, 1200.00],
                ['Николаева', 'Анна', 'ИТ-103', 165, '2001-04-18', 4.6, 2200.00],
                ['Федоров', 'Михаил', 'ИТ-103', 190, '1998-08-30', 3.9, 1100.00],
                
                // Группа ИБ-201
                ['Морозов', 'Артем', 'ИБ-201', 177, '1999-06-12', 4.8, 2300.00],
                ['Зайцева', 'Ольга', 'ИБ-201', 172, '2000-02-28', 4.1, 1300.00],
                ['Егоров', 'Павел', 'ИБ-201', 185, '1999-10-15', 3.7, 900.00],
            ]
        );
    }
}
