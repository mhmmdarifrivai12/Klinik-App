<?php
class Kunjungan extends CActiveRecord
{
    public $pasienNama; // untuk filter cari pasien nama

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'kunjungan';
    }

    public function rules()
    {
        return [
            ['pasien_id, jenis_kunjungan', 'required'],
            ['pasien_id, created_by, updated_by', 'numerical', 'integerOnly'=>true],
            ['jenis_kunjungan', 'length', 'max'=>50],
            ['status', 'length', 'max'=>20],
            ['updated_at, tanggal_kunjungan', 'safe'],
            ['id, pasien_id, jenis_kunjungan, status, tanggal_kunjungan', 'safe', 'on'=>'search'],
        ];
    }

    public function relations()
    {
        return [
            'pasien' => [self::BELONGS_TO, 'Pasien', 'pasien_id'],

            // Perhatikan penamaan relasi, gunakan plural jika one-to-many
            'kunjunganTindakan' => [self::HAS_MANY, 'KunjunganTindakan', 'kunjungan_id'],
            'kunjunganObat' => [self::HAS_MANY, 'KunjunganObat', 'kunjungan_id'],
            'pembayaran' => [self::HAS_ONE, 'Pembayaran', 'kunjungan_id'], 
        ];
    }


    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pasien_id' => 'Pasien',
            'jenis_kunjungan' => 'Jenis Kunjungan',
            'status' => 'Status',
            'tanggal_kunjungan' => 'Tanggal Kunjungan',
            'created_by' => 'Dibuat Oleh',
            'updated_at' => 'Tanggal Update',
            'updated_by' => 'Diupdate Oleh',
        ];
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->with = ['pasien'];
        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.jenis_kunjungan', $this->jenis_kunjungan, true);
        $criteria->compare('t.status', $this->status, true);
        $criteria->compare('pasien.nama', $this->pasienNama, true);

        return new CActiveDataProvider($this, [
            'criteria'=>$criteria,
            'pagination'=>['pageSize'=>10],
            'sort'=>[
                'attributes'=>[
                    'pasienNama'=>[
                        'asc'=>'pasien.nama',
                        'desc'=>'pasien.nama DESC',
                    ],
                    '*',
                ],
            ],
        ]);
    }
}
