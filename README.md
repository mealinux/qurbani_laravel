# Qurbani Laravel App


projeye dizinine girip `docker compose up -d` konutunu çalıştırın

sonrasında `localhost:8080` adresine giderek db'inizi oluşturun gerekli ayarları `.env` dosyasında yapın

env bilgileri aşağıdaki gibidir

	  DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=qurbani //oluşturduğunuz db adı buraya gelecek
    DB_USERNAME=root //8080 portunda phpmyadmin kullanıcı adı
    DB_PASSWORD=secret  //8080 portunda phpmyadmin kullanıcı şifresi

.env'de ayrıca şu ayarlarıda değiştirin

    SESSION_DRIVER=redis
    BROADCAST_CONNECTION=pusher
    QUEUE_CONNECTION=redis
    CACHE_STORE=redis

aşağıdaki ayarlarıda `.env` dosyasınıza ekleyin

    PUSHER_APP_ID=1926720
    PUSHER_APP_KEY=098568305ee34cdb17bf
    PUSHER_APP_SECRET=0a99d7290cf4f0e40be2
    PUSHER_APP_CLUSTER=eu
    PUSHER_PORT=443

sonrasında proje dizininde `docker exec -ti php bash` komutu ile container'a girin ve şu komutu çalıştırın `php artisan migrate --seed`

daha sonra `php artisan queue:work` ile kuyruğu başlatın
