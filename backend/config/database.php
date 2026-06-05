<?php
class Database {
    private $db;
    private $dbPath;

    public function __construct() {
        $this->dbPath = __DIR__ . '/../destinations.db';
        $this->connect();
        $this->initTables();
        $this->initSampleData();
    }

    private function connect() {
        try {
            $this->db = new PDO('sqlite:' . $this->dbPath);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    private function initTables() {
        // Destinations table
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS destinations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT NOT NULL,
                latitude REAL NOT NULL,
                longitude REAL NOT NULL,
                region TEXT NOT NULL,
                category TEXT NOT NULL,
                image_url TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Reviews table
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS reviews (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                comment TEXT NOT NULL,
                rating INTEGER NOT NULL CHECK(rating >= 1 AND rating <= 5),
                author TEXT NOT NULL,
                destination_id INTEGER NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
            )
        ");
    }

    private function initSampleData() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM destinations");
        $result = $stmt->fetch();
        
        if ($result['count'] == 0) {
            $destinations = [
                [
                    'name' => 'Водопад Крънчовица',
                    'description' => 'Един от най-красивите водопади в България, намиращ се в Западна Стара планина. Водопадът е висок около 30 метра и заобиколен от буйна зеленина. Достъпът е лесен, подходящ за семейства.',
                    'latitude' => 42.7339,
                    'longitude' => 25.4858,
                    'region' => 'София',
                    'category' => 'Водопад',
                    'image_url' => null
                ],
                [
                    'name' => 'Екопътека Водопади',
                    'description' => 'Живописна екопътека в Родопите, водеща до няколко красиви водопада. Пътеката е добре маркирана и предлага невероятни гледки към планината.',
                    'latitude' => 41.6533,
                    'longitude' => 24.7239,
                    'region' => 'Пловдив',
                    'category' => 'Екопътека',
                    'image_url' => null
                ],
                [
                    'name' => 'Пещера Дяволското гърло',
                    'description' => 'Една от най-впечатляващите пещери в България, известна с огромния си вход и подземната река. Пещерата предлага уникално преживяване за посетителите.',
                    'latitude' => 41.7333,
                    'longitude' => 24.7167,
                    'region' => 'Пловдив',
                    'category' => 'Пещера',
                    'image_url' => null
                ],
                [
                    'name' => 'Каньонът на река Ерус',
                    'description' => 'Малко известен, но изключително красив каньон в Източна Стара планина. Каньонът предлага впечатляващи скални образувания и кристално чиста вода.',
                    'latitude' => 43.2167,
                    'longitude' => 27.9167,
                    'region' => 'Варна',
                    'category' => 'Каньон',
                    'image_url' => null
                ],
                [
                    'name' => 'Езеро Сребърна',
                    'description' => 'Природен резерват и езеро близо до Силистра, дом на много редки птици. Мястото е идеално за наблюдение на птици и разходки сред природата.',
                    'latitude' => 44.1167,
                    'longitude' => 27.4167,
                    'region' => 'Русе',
                    'category' => 'Езеро',
                    'image_url' => null
                ],
                [
                    'name' => 'Село Ковачевица',
                    'description' => 'Историческо село в Родопите, запазило автентичната си архитектура от XIX век. Селото е известно с каменните си къщи и спокойна атмосфера.',
                    'latitude' => 41.5667,
                    'longitude' => 23.9167,
                    'region' => 'Пловдив',
                    'category' => 'Село',
                    'image_url' => null
                ],
                [
                    'name' => 'Връх Ботев',
                    'description' => 'Най-високият връх в Стара планина (2376 м). От върха се открива невероятна панорама към цяла България. Достъпът е от хижа Рай.',
                    'latitude' => 42.7333,
                    'longitude' => 24.8833,
                    'region' => 'Пловдив',
                    'category' => 'Планина',
                    'image_url' => null
                ],
                [
                    'name' => 'Водопад Райското пръскало',
                    'description' => 'Най-високият водопад в България (124.5 м), намиращ се в Национален парк Централен Балкан. Водопадът е впечатляващ природен феномен.',
                    'latitude' => 42.7167,
                    'longitude' => 24.8833,
                    'region' => 'Пловдив',
                    'category' => 'Водопад',
                    'image_url' => null
                ],
                [
                    'name' => 'Екопътека Лесопарк Боровец',
                    'description' => 'Лесна екопътека в близост до Боровец, подходяща за семейства. Пътеката минава през борови гори и предлага красиви гледки към Рила.',
                    'latitude' => 42.2667,
                    'longitude' => 23.6167,
                    'region' => 'София',
                    'category' => 'Екопътека',
                    'image_url' => null
                ],
                [
                    'name' => 'Пещера Леденика',
                    'description' => 'Една от най-красивите пещери в България, известна със своите сталактити и сталагмити. Пещерата е добре осветлена и достъпна за посетители.',
                    'latitude' => 43.0167,
                    'longitude' => 23.5167,
                    'region' => 'София',
                    'category' => 'Пещера',
                    'image_url' => null
                ],
                [
                    'name' => 'Село Боженци',
                    'description' => 'Архитектурен резерват от XIX век, разположен в подножието на Стара планина. Селото е запазило автентичния си вид с каменни и дървени къщи.',
                    'latitude' => 42.9167,
                    'longitude' => 25.4167,
                    'region' => 'Велико Търново',
                    'category' => 'Село',
                    'image_url' => null
                ],
                [
                    'name' => 'Водопад Мухар',
                    'description' => 'Красив водопад в Източна Рила с височина около 20 метра. Заобиколен е от буйна растителност и предлага прохлада през лятото.',
                    'latitude' => 42.1833,
                    'longitude' => 23.5667,
                    'region' => 'София',
                    'category' => 'Водопад',
                    'image_url' => null
                ],
                [
                    'name' => 'Езеро Рибарница',
                    'description' => 'Планинско езеро в Рила, разположено на височина около 2000 м. Около него има красиви алпийски ливади и панорамни гледки.',
                    'latitude' => 42.1333,
                    'longitude' => 23.4333,
                    'region' => 'София',
                    'category' => 'Езеро',
                    'image_url' => null
                ],
                [
                    'name' => 'Каньон Триград',
                    'description' => 'Впечатляващ каньон в Родопите с дължина около 7 км. Стените му достигат до 300 м височина и са дом на много редки птици.',
                    'latitude' => 41.5667,
                    'longitude' => 24.4333,
                    'region' => 'Пловдив',
                    'category' => 'Каньон',
                    'image_url' => null
                ],
                [
                    'name' => 'Село Етър',
                    'description' => 'Етнографски музей на открито, показващ българския бит и култура от XIX век. Селото е разположено в живописна местност.',
                    'latitude' => 42.8833,
                    'longitude' => 25.4833,
                    'region' => 'Велико Търново',
                    'category' => 'Село',
                    'image_url' => null
                ],
                [
                    'name' => 'Водопад Боров камък',
                    'description' => 'Малък но красив водопад в Западна Стара планина, намиращ се в близост до село Боров камък. Идеален за кратка разходка.',
                    'latitude' => 42.8667,
                    'longitude' => 25.4333,
                    'region' => 'София',
                    'category' => 'Водопад',
                    'image_url' => null
                ],
                [
                    'name' => 'Екопътека Витоша',
                    'description' => 'Няколко маркирани пътеки във Витоша, водещи до Черни връх и други интересни места. Подходящи за всички нива на подготовка.',
                    'latitude' => 42.6167,
                    'longitude' => 23.3167,
                    'region' => 'София',
                    'category' => 'Екопътека',
                    'image_url' => null
                ],
                [
                    'name' => 'Пещера Бачо Киро',
                    'description' => 'Една от най-старите пещери в България, разположена в Дряновския манастир. Съдържа интересни сталактити и сталагмити.',
                    'latitude' => 42.9167,
                    'longitude' => 25.5167,
                    'region' => 'Велико Търново',
                    'category' => 'Пещера',
                    'image_url' => null
                ],
                [
                    'name' => 'Връх Мусала',
                    'description' => 'Най-високият връх на Балканския полуостров (2925 м). От него се открива невероятна панорама към Рила и околните планини.',
                    'latitude' => 42.1333,
                    'longitude' => 23.5833,
                    'region' => 'София',
                    'category' => 'Планина',
                    'image_url' => null
                ],
                [
                    'name' => 'Село Широка лъка',
                    'description' => 'Автентично родопско село с запазена архитектура от XIX век. Известно е с красивите си къщи и църквата Успение Богородично.',
                    'latitude' => 41.6333,
                    'longitude' => 24.4667,
                    'region' => 'Пловдив',
                    'category' => 'Село',
                    'image_url' => null
                ],
                [
                    'name' => 'Водопад Скакля',
                    'description' => 'Най-високият водопад в България (141 м), намиращ се в Стара планина. Водопадът е впечатляващ природен феномен.',
                    'latitude' => 43.0667,
                    'longitude' => 23.5667,
                    'region' => 'София',
                    'category' => 'Водопад',
                    'image_url' => null
                ]
            ];

            $stmt = $this->db->prepare("INSERT INTO destinations (name, description, latitude, longitude, region, category, image_url) VALUES (:name, :description, :latitude, :longitude, :region, :category, :image_url)");
            
            foreach ($destinations as $dest) {
                $stmt->execute($dest);
            }

            // Add sample reviews
            $reviews = [
                ['comment' => 'Невероятно място! Препоръчвам на всички.', 'rating' => 5, 'author' => 'Иван Петров', 'destination_id' => 1],
                ['comment' => 'Лесно достъпно и много красиво.', 'rating' => 4, 'author' => 'Мария Иванова', 'destination_id' => 1],
                ['comment' => 'Пътеката е добре маркирана, гледките са страхотни.', 'rating' => 5, 'author' => 'Георги Димитров', 'destination_id' => 2],
                ['comment' => 'Уникално преживяване! Пещерата е впечатляваща.', 'rating' => 5, 'author' => 'Анна Николова', 'destination_id' => 3],
                ['comment' => 'Малко трудно за намиране, но си заслужава.', 'rating' => 4, 'author' => 'Петър Стоянов', 'destination_id' => 4],
                ['comment' => 'Идеално място за наблюдение на птици!', 'rating' => 5, 'author' => 'Елена Георгиева', 'destination_id' => 5],
                ['comment' => 'Автентично село с невероятна атмосфера.', 'rating' => 5, 'author' => 'Димитър Василев', 'destination_id' => 6],
                ['comment' => 'Трудно изкачване, но гледката е невероятна.', 'rating' => 5, 'author' => 'Светлана Иванова', 'destination_id' => 7],
                ['comment' => 'Водопадът е огромен! Струва си да се види.', 'rating' => 5, 'author' => 'Александър Петров', 'destination_id' => 8],
                ['comment' => 'Лесна разходка, подходяща за деца.', 'rating' => 4, 'author' => 'Мария Димитрова', 'destination_id' => 9],
                ['comment' => 'Пещерата е добре осветена и достъпна.', 'rating' => 4, 'author' => 'Николай Стоянов', 'destination_id' => 10],
                ['comment' => 'Къщите са запазени прекрасно, като в музей.', 'rating' => 5, 'author' => 'Веселина Колева', 'destination_id' => 11],
                ['comment' => 'Прохладно място за горещите дни.', 'rating' => 4, 'author' => 'Борислав Тодоров', 'destination_id' => 12],
                ['comment' => 'Езерото е кристално чисто и красиво.', 'rating' => 5, 'author' => 'Калина Ангелова', 'destination_id' => 13],
                ['comment' => 'Каньонът е впечатляващ със своите скали.', 'rating' => 5, 'author' => 'Мартин Иванов', 'destination_id' => 14],
                ['comment' => 'Много интересно за деца и възрастни.', 'rating' => 5, 'author' => 'Габриела Петрова', 'destination_id' => 15],
                ['comment' => 'Скрито съкровище, малко хора го знаят.', 'rating' => 4, 'author' => 'Станислав Димитров', 'destination_id' => 16],
                ['comment' => 'Витоша е винаги красива, пътеките са добри.', 'rating' => 4, 'author' => 'Диана Николова', 'destination_id' => 17],
                ['comment' => 'Пещерата е стара и интересна, но е тъмна.', 'rating' => 3, 'author' => 'Виктор Георгиев', 'destination_id' => 18],
                ['comment' => 'Най-високият връх, невероятно преживяване!', 'rating' => 5, 'author' => 'Христина Василева', 'destination_id' => 19],
                ['comment' => 'Родопско село с много чар и история.', 'rating' => 5, 'author' => 'Йордан Петров', 'destination_id' => 20]
            ];

            $stmt = $this->db->prepare("INSERT INTO reviews (comment, rating, author, destination_id) VALUES (:comment, :rating, :author, :destination_id)");
            
            foreach ($reviews as $review) {
                $stmt->execute($review);
            }
        }
    }

    public function getConnection() {
        return $this->db;
    }
}
