<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%horario_materia}}`.
 */
class m260304_232628_create_horario_materia_table extends Migration
{
     public function up()
    {
        $this->createTable('horario_materia', [
            'id' => $this->primaryKey(),
            'id_materia' => $this->integer()->notNull(),
            'id_reserva' => $this->integer()->notNull(),
            'fh_desde' => $this->dateTime()->notNull(),
            'fh_hasta' => $this->dateTime()->notNull(),
        ]);

        // Claves foráneas
        $this->addForeignKey(
            'fk_horario_materia_materia',
            'horario_materia',
            'id_materia',
            'materia',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_horario_materia_reserva',
            'horario_materia',
            'id_reserva',
            'reserva_aula',
            'id',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropForeignKey('fk_horario_materia_materia', 'horario_materia');
        $this->dropForeignKey('fk_horario_materia_reserva', 'horario_materia');
        $this->dropTable('horario_materia');
    }
}