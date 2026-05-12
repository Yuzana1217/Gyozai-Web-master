## GYOZAI

プロジェクトフォルダの構造：
```
├── config/
├── services/
│   ├── web_app/    --> ララベルのソースコード
│   └── web_server/
├── .gitignore
├── cloudbuild.yml
├── docker-compose.yml
└── readme.md
```

-----
## ローカル環境に展開するために２つの方法があります。

### 方法１:WINDOWSのXAMPPを使用します。
(WINDOWSを使う人に簡単な方法)

#### ステップ１： XAMPPをインストール
インストール方法：https://techacademy.jp/magazine/1722

#### ステップ２: COMPOSERをインストール
インストール方法：https://www.sejuku.net/blog/82454

#### ステップ３：ソースコードをクローン
```
git clone https://github.com/quy-setjapan/gyozai.git
```

#### ステップ４：ファイル`.env`を作成
Windows PowerShellを開き、次のコマンドを貼り付けます
```
# 作業ディレクトリ：プロジェクトのルートフォルダー
cd services/web_app
Copy-Item .env.example .env
```

#### ステップ５：`.env`ファイルのデータベース接続情報を編集
XAMPPのMySQLにデータベースを新規作成し、そのDB名やユーザ名とパスワードを指定します。

#### ステップ６：`composer install`のコマンドを実行する
```
# Windows PowerShellで
# 作業ディレクトリ：プロジェクトのルートフォルダー
cd services/web_app
composer install
```

#### ステップ７：ララベルキーを生成
```
# Windows PowerShellで
# 作業ディレクトリ：プロジェクトのルートフォルダー
cd services/web_app
php artisan key:generate
```

#### ステップ８：Migrate データベース
```
# Windows PowerShellで
# 作業ディレクトリ：プロジェクトのルートフォルダー
cd services/web_app
php artisan migrate --seed 
```

#### ステップ９：サーバーを起動
```
# Windows PowerShellで
# 作業ディレクトリ：プロジェクトのルートフォルダー
cd services/web_app
php artisan serve --port 9900
```

##### アプリケーションにアクセスURL：
```
http://localhost:9900
```

------

### 方法２：DOCKERを使用します。
（DOCKER経験がある人簡単方法）

#### ステップ１：WINDOWS10にDOCKERをインストール:
インストール方法：https://docs.docker.com/docker-for-windows/install/

#### ステップ２：WINDOWS10のGITBASHをインストール：
インストール方法：https://gitforwindows.org/

#### ステップ３：ソースコードをクローン
```
git clone https://github.com/quy-setjapan/gyozai.git
```

#### ステップ４：１つのコマンドで実行する：
```
# GITBASHで
# 作業ディレクトリ：プロジェクトのルートフォルダー
docker-compose up -d 
```

##### アプリケーションにアクセスURL：
```
http://localhost:9900
```
##### データベース管理にアクセスURL：
```
URL: http://localhost:9901

ログイン情報:
    Server: database
    Username: gyozai
    Password: 123456789
    Database: gyozai
```

##### コマンド

* `.env.example`から` .env`ファイルをコピーします
```
cd services/web_app
cp .env.example .env
```

* Composerインストールコマンド：
```
cd services/web_app
docker run --rm -v /${PWD}:/app ngocquyhoang/composer:gd composer install
```

* ララベルキーを生成するのコマンド：
```
docker exec -it web_app php artisan key:generate
```

* Migrate データベース：
```
docker exec -it web_app php artisan migrate
```

## メール設定

### 「SENDGRID」アカウントを登録
URL: https://sendgrid.com/

登録したあとに、メール確認必要です。
### 「SMTP」情報設定

ララベルにSMTP情報は「.env」ファイルで設定します。

```
MAIL_DRIVER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=<SENDGRID_USER_NAME>
MAIL_PASSWORD=<SENDGRID_PASSWORD>
MAIL_ENCRYPTION=tls
```
【SENDGRID_USER_NAME】と【SENDGRID_PASSWORD】は登録情報です。

以上です。どうぞよろしくお願い致します。
