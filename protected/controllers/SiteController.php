<?php

class SiteController extends Controller
{
    /**
     * Declares class-based actions.
     */
    public function actions()
    {
        return array(
            // captcha action renders the CAPTCHA image displayed on the contact page
            'captcha' => array(
                'class' => 'CCaptchaAction',
                'backColor' => 0xFFFFFF,
            ),
            // page action renders "static" pages stored under 'protected/views/site/pages'
            // They can be accessed via: index.php?r=site/page&view=FileName
            'page' => array(
                'class' => 'CViewAction',
            ),
        );
    }

    /**
     * This is the default 'index' action.
     */
    public function actionIndex()
    {
        if (!Yii::app()->user->isGuest) {
            // redirect ke dashboard sesuai role
            $role = Yii::app()->user->getState('role');
            if ($role === 'admin') {
                $this->redirect(['admin/dashboard']);
            } elseif ($role === 'pendaftaran') {
                $this->redirect(['pendaftaran/index']);
            } elseif ($role === 'dokter') {
                $this->redirect(['dokter/index']);
            } elseif ($role === 'kasir') {
                $this->redirect(['kasir/index']);
            }
        }

        $this->render('index');
    }

    /**
     * Login action.
     */
    public function actionLogin()
    {
        $model = new LoginForm();

        if (isset($_POST['LoginForm'])) {
            $model->attributes = $_POST['LoginForm'];

            if ($model->validate() && $model->login()) {
                $role = Yii::app()->user->getState('role');
                switch ($role) {
                    case 'admin':
                        $this->redirect(['admin/dashboard']);
                        break;
                    case 'pendaftaran':
                        $this->redirect(['pendaftaran/index']);
                        break;
                    case 'dokter':
                        $this->redirect(['dokter/index']);
                        break;
                    case 'kasir':
                        $this->redirect(['kasir/index']);
                        break;
                    default:
                        $this->redirect(Yii::app()->homeUrl);
                        break;
                }
            }
        }

        $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     */
    public function actionLogout()
    {
        Yii::app()->user->logout();
        $this->redirect(Yii::app()->homeUrl);
    }
    public function actionRegister()
    {
        $model = new RegisterForm();

        if (isset($_POST['RegisterForm'])) {
            $model->attributes = $_POST['RegisterForm'];
            if ($model->validate()) {
                $user = new Users();
                $user->username = $model->username;
                $user->raw_password = $model->password;  // ini properti virtual yang di-hash di beforeSave
                $user->role = $model->role ?? 'pendaftaran';

                if ($user->save()) {
                    Yii::app()->user->setFlash('success', 'Registrasi berhasil. Silakan login.');
                    $this->redirect(['site/login']);
                } else {
                    Yii::app()->user->setFlash('error', 'Gagal menyimpan data user.');
                }
            }
        }

        $this->render('register', ['model' => $model]);
    }

}
