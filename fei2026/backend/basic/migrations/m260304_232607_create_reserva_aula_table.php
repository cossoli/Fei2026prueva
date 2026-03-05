<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%reserva_aula}}`.
 */
class m260304_232607_create_reserva_aula_table extends Migration
{
  
    public function up()
    {
        $this->createTable('reserva_aula', [
            'id' => $this->primaryKey(),
            'id_aula' => $this->integer()->notNull(),
            'fh_desde' => $this->dateTime()->notNull(),
            'fh_hasta' => $this->dateTime()->notNull(),
            'observacion' => $this->string(256),
        ]);

        // Clave foránea a aula
        $this->addForeignKey(
            'fk_reserva_aula_aula',
            'reserva_aula',
            'id_aula',
            'aula',
            'id',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropForeignKey('fk_reserva_aula_aula', 'reserva_aula');
        $this->dropTable('reserva_aula');
    }
}