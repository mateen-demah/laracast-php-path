FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip composer nodejs npm

WORKDIR /app
COPY . .

RUN composer install --no-dev
RUN npm install
RUN npm run build

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=10000"]
