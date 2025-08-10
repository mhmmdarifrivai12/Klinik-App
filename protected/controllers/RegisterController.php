    <?php
class RegisterController extends Controller
{
    public function actionIndex()
    {
        $model = new RegisterForm;

        if (isset($_POST['RegisterForm'])) {
            $model->attributes = $_POST['RegisterForm'];
            if ($model->validate()) {
                $user = new User;
                $user->username = $model->username;
                $user->password = md5($model->password); // hash password, sebaiknya pakai hash yang lebih aman seperti bcrypt
                $user->role = $model->role ?? 'pendaftaran'; // ambil role dari form atau default 'pendaftaran'

                if ($user->save()) {
                    Yii::app()->user->setFlash('success', 'Registrasi berhasil. Silakan login.');
                    $this->redirect(['site/login']);
                } else {
                    Yii::app()->user->setFlash('error', 'Gagal menyimpan user baru.');
                }
            }
        }

        $this->render('index', ['model' => $model]);
    }
}
