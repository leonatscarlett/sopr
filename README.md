Программа для осуществления диспансерного учета по нозологиям слизистой оболочки рта.
Требования:
Apache 2
Mysql 8.0
php 7.4
Установка:
Репозиторий представляет из себя папку с сайтом для Apache 2. По умолчанию программа записывает данные в базу данных soprdb в таблицу patientdb. Имя пользователя - connector, пароль - collector. Разметка таблицы в БД soprdb приведена в файле soprdb.sql.
Для установки в среде Linux (Ubuntu 20.04) рекомендуется следующая последовательность комманд:
sudo apt-get update && sudo apt-get install apache2
sudo apt install mysql-server
sudo mysql
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password by 'ВВЕДИТЕ ЗДЕСЬ ПАРОЛЬ ROOT';
ADD USER 'collector'@'localhost' IDENTIFIED WITH mysql_native_password by 'connector';
exit
sudo mysql_secure_installation
sudo apt-get install php libapache2-mod-php php-mysql
sudo apt-get install phpmyadmin
sudo nano /etc/apache2/apache2.conf
ДОБАВИТЬ В КОНЦЕ ФАЙЛА СТРОКУ Include /etc/phpmyadmin/apache.conf
sudo nano /etc/apache2/sites-available/000-default.conf
ЗАМЕНИТЬ В СТРОКЕ DocumentRoot html на sopr
git clone -b development https://gitflic.ru/project/terstomrzgmu/sopr.git /var/www/sopr/
cd /var/www/sopr
php load_font.php 'Times New Roman' /var/www/sopr/times.ttf
systemctl restart apache2