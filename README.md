# Скритите кътчета на България (Destination Finder)

Платформа за споделяне на локални туристически дестинации в България, фокусираща се върху малко известни, но красиви места.

## Технологии

### Backend
- PHP 8.2
- Apache
- SQLite
- PDO

### Frontend
- React 18
- Vite
- React Router
- Leaflet.js (интерактивна карта)
- TailwindCSS
- Axios
- Nginx

## Функционалности

### Backend API
- **Destinations API**
  - GET `/api/destinations` - Вземи всички дестинации
  - GET `/api/destinations/{id}` - Вземи дестинация по ID
  - GET `/api/destinations/region/{region}` - Филтрирай по регион
  - GET `/api/destinations/category/{category}` - Филтрирай по категория
  - GET `/api/destinations/filter?region={region}&category={category}` - Комбиниран филтър
  - GET `/api/destinations/search?keyword={keyword}` - Търсене по ключова дума
  - POST `/api/destinations` - Добави нова дестинация
  - PUT `/api/destinations/{id}` - Обнови дестинация
  - DELETE `/api/destinations/{id}` - Изтрий дестинация

- **Reviews API**
  - GET `/api/reviews` - Вземи всички отзиви
  - GET `/api/reviews/destination/{destinationId}` - Вземи отзиви за дестинация
  - POST `/api/reviews` - Добави нов отзив
  - DELETE `/api/reviews/{id}` - Изтрий отзив

### Frontend
- Интерактивна карта с Leaflet.js
- Търсачка по ключови думи
- Филтриране по регион и категория
- Карти за всяка дестинация
- Детайлна страница с карта
- Система за отзиви и оценки
- Форма за добавяне на нови дестинации

## Docker Контейнеризация

### Структура на Docker конфигурацията

Проектът е контейнеризиран с Docker и Docker Compose. Съдържа два основни компонента:

1. **Backend Service** - PHP/Apache сървър
2. **Frontend Service** - React/Nginx сървър

### Docker файлове

- `backend/Dockerfile` - Конфигурация за PHP backend контейнер
- `frontend/Dockerfile` - Конфигурация за React frontend контейнер
- `frontend/nginx.conf` - Nginx конфигурация за frontend
- `docker-compose.yml` - Оркестрация на всички услуги
- `backend/.dockerignore` - Файлове за изключване от backend контейнера
- `frontend/.dockerignore` - Файлове за изключване от frontend контейнера

### Как се изграждат и стартират контейнерите

#### Изграждане на контейнерите:
```bash
docker-compose build
```

#### Стартиране на контейнерите:
```bash
docker-compose up -d
```

#### Спиране на контейнерите:
```bash
docker-compose down
```

#### Преглед на логовете:
```bash
docker-compose logs -f
```

#### Рестартиране на контейнерите:
```bash
docker-compose restart
```

### Структура на проекта

```
DestinationFinder/
├── backend/
│   ├── api/                    # PHP API endpoints
│   │   ├── destinations.php
│   │   └── reviews.php
│   ├── config/                 # Database configuration
│   │   └── database.php
│   ├── Dockerfile              # Backend Docker configuration
│   ├── .dockerignore           # Files to exclude from Docker
│   └── .htaccess               # Apache URL rewriting
├── frontend/
│   ├── src/
│   │   ├── components/         # React components
│   │   │   ├── AddDestination.jsx
│   │   │   ├── DestinationCard.jsx
│   │   │   ├── DestinationDetails.jsx
│   │   │   ├── FilterPanel.jsx
│   │   │   ├── Home.jsx
│   │   │   ├── Navbar.jsx
│   │   │   ├── ReviewForm.jsx
│   │   │   ├── ReviewList.jsx
│   │   │   └── SearchBar.jsx
│   │   ├── App.jsx
│   │   ├── main.jsx
│   │   └── index.css
│   ├── Dockerfile              # Frontend Docker configuration
│   ├── nginx.conf              # Nginx configuration
│   ├── .dockerignore           # Files to exclude from Docker
│   ├── index.html
│   ├── package.json
│   ├── tailwind.config.js
│   └── vite.config.js
├── docker-compose.yml          # Docker Compose orchestration
└── README.md
```

### Как работи всеки от компонентите

#### Backend Service (PHP/Apache)
- Използва PHP 8.2 с Apache web сървър
- SQLite база данни за съхранение на дестинации и отзиви
- REST API endpoints за CRUD операции
- Автоматично създаване на база данни и зареждане на примерни данни при първо стартиране
- Достъпен на порт 8000 вътре в Docker мрежата

#### Frontend Service (React/Nginx)
- Multi-stage Docker build:
  1. Build stage: Node.js за изграждане на React приложението
  2. Production stage: Nginx за сервиране на статични файлове
- Nginx конфигуриран като reverse proxy за API заявките към backend
- Оптимизиран production build с Vite
- Достъпен на порт 80

### Комуникация между услугите

- Frontend и Backend са свързани чрез Docker bridge мрежа (`destination-network`)
- Nginx във frontend контейнера проксира всички `/api` заявки към backend контейнера
- Backend е достъпен вътрешно като `http://backend:80`
- Frontend е достъпен външно на `http://localhost:80`
- CORS конфигурация позволява комуникация между услугите

### Достъп до приложението

След стартиране с Docker Compose:
- Frontend: http://localhost:80
- Backend API: http://localhost:8000/api/destinations

### Локално стартиране (без Docker)

#### Предварителни изисквания
- PHP 8.2 или по-нова версия
- Node.js 18 или по-нова версия
- npm

#### Backend
```bash
cd backend
php -S localhost:8000
```

#### Frontend
```bash
cd frontend
npm install
npm run dev
```

Frontend-ът ще стартира на `http://localhost:5173`

## База данни

Приложението използва SQLite база данни. При стартиране автоматично се създават таблиците:
- `destinations` - съдържа информация за дестинациите
- `reviews` - съдържа отзивите и оценките

При първо стартиране се зареждат примерни данни за 20 дестинации в България с отзиви.

## Лиценз

Този проект е създаден за образователни цели.