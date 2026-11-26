FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip composer nodejs npm

WORKDIR /app
COPY . .

RUN composer install --no-dev
RUN npm install
RUN npm run build
RUN chmod +x docker/start.sh

CMD ["./docker/start.sh"]
