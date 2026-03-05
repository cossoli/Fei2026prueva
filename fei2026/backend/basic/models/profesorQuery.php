<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[profesor]].
 *
 * @see profesor
 */
class profesorQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return profesor[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return profesor|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
