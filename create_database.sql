-- Создание базы данных для приложения "Домашняя бухгалтерия"
-- Выполните эту команду от пользователя postgres

-- Удалить базу данных, если она существует (ОСТОРОЖНО: это удалит все данные!)
-- DROP DATABASE IF EXISTS home_accounting;

-- Создать новую базу данных
CREATE DATABASE home_accounting
    WITH 
    OWNER = postgres
    ENCODING = 'UTF8'
    LC_COLLATE = 'C'
    LC_CTYPE = 'C'
    TABLESPACE = pg_default
    CONNECTION LIMIT = -1;

-- Комментарий к базе данных
COMMENT ON DATABASE home_accounting IS 'База данных для приложения домашней бухгалтерии';


