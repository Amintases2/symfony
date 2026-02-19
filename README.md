Чтобы развернуть проект:

```
# 0. Собрать контейнеры
docker compose up -d --build

# 1. Удалить существующую базу данных, если есть
docker compose exec app php bin/console doctrine:database:drop --force

# 2. Создать новую базу данных, если нет
docker compose exec app php bin/console doctrine:database:create

# 3. Применить миграции
docker compose exec app php bin/console doctrine:migrations:migrate

# 4. Загрузить фикстуры
docker compose exec app php bin/console doctrine:fixtures:load
```
