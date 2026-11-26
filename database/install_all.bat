@echo off
set MYSQL=C:\xampp\mysql\bin\mysql.exe
echo Dropping and recreating beautysphere database...
"%MYSQL%" -u root -e "DROP DATABASE IF EXISTS beautysphere;"
"%MYSQL%" -u root < "%~dp0beautysphere.sql"
"%MYSQL%" -u root < "%~dp0seed_enhancements.sql"
"%MYSQL%" -u root < "%~dp0seed_orders.sql"
echo Done. Open http://localhost/beautysphere
pause
