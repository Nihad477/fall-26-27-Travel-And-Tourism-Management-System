-- =====================================================================
-- travestro.sql  -  The TRAVESTRO database: tables and sample data
-- ---------------------------------------------------------------------
-- How to use it:
--   1. Start Apache and MySQL in the XAMPP Control Panel.
--   2. Open http://localhost/phpmyadmin and choose the "Import" tab.
--   3. Choose this file and press "Import".
--
-- Importing again deletes the old tables and puts the sample data back,
-- so it is also the "reset" button while you test.
-- Most dates are counted from today, so the demo always looks current.
--
-- Every password below is stored with password_hash() (bcrypt).
-- Sample accounts (username / password):
--   admin / travestro1          traveler / traveler1     tarannum / tarannum1
--   guide / guide1234           provider / provider1
--   mehedi_guide / guide1234    (Pending)
--   whiteorchid / provider1     (Pending)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS travestro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travestro;

SET NAMES utf8mb4;
SET time_zone = '+06:00';

-- Child tables are dropped before the tables they point to
DROP TABLE IF EXISTS activity_log;
DROP TABLE IF EXISTS currency_rates;
DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS friends;
DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS seat_bookings;
DROP TABLE IF EXISTS buses;
DROP TABLE IF EXISTS blocked_nights;
DROP TABLE IF EXISTS room_requests;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS itinerary_items;
DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS tours;
DROP TABLE IF EXISTS promo_codes;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS decisions;
DROP TABLE IF EXISTS providers;
DROP TABLE IF EXISTS guides;
DROP TABLE IF EXISTS travellers;
DROP TABLE IF EXISTS users;


-- =====================================================================
-- 1. PEOPLE  (one row in users + one row in the table of the role)
-- =====================================================================

CREATE TABLE users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(60)  NOT NULL,
    username      VARCHAR(20)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL UNIQUE,
    phone         VARCHAR(11)  NULL,
    birth_date    DATE         NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('Admin', 'Traveller', 'Guide', 'Provider') NOT NULL,
    status        ENUM('Active', 'Pending', 'Suspended', 'Rejected') NOT NULL DEFAULT 'Active',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Extra sign-up details of a traveller
CREATE TABLE travellers (
    user_id    INT PRIMARY KEY,
    home_city  VARCHAR(30) NOT NULL,
    trip_types VARCHAR(60) NOT NULL,             -- e.g. "Nature, Beach"
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Extra sign-up details of a tour guide
CREATE TABLE guides (
    user_id     INT PRIMARY KEY,
    licence_no  VARCHAR(10) NOT NULL UNIQUE,     -- TG-12345
    years_exp   TINYINT     NOT NULL,
    region      VARCHAR(40) NOT NULL,
    languages   VARCHAR(60) NOT NULL,            -- e.g. "Bangla, English"
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Extra sign-up details of a hotel or transport company
CREATE TABLE providers (
    user_id    INT PRIMARY KEY,
    trade_no   VARCHAR(12) NOT NULL UNIQUE,      -- TRD-123456
    offer_type ENUM('Hotel', 'Transport', 'Both') NOT NULL,
    address    VARCHAR(150) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);


-- =====================================================================
-- 2. ADMIN  (Leader)
-- =====================================================================

-- Approval Desk: every approve / reject of a guide or provider
CREATE TABLE decisions (
    decision_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,                    -- the account that was checked
    admin_id    INT NOT NULL,                    -- the admin who decided
    decision    ENUM('Approved', 'Rejected') NOT NULL,
    reason      VARCHAR(150) NOT NULL DEFAULT '',
    decided_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)  REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(user_id)
);

CREATE TABLE tickets (
    ticket_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    subject    VARCHAR(80)  NOT NULL,
    message    VARCHAR(500) NOT NULL,
    priority   ENUM('High', 'Medium', 'Low') NOT NULL DEFAULT 'Medium',
    status     ENUM('Open', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE promo_codes (
    promo_id   INT AUTO_INCREMENT PRIMARY KEY,
    code       VARCHAR(15) NOT NULL UNIQUE,      -- WINTER25
    percent    TINYINT     NOT NULL,             -- 5 to 50
    starts_on  DATE        NOT NULL,
    ends_on    DATE        NOT NULL,
    note       VARCHAR(80) NOT NULL DEFAULT '',
    created_by INT NOT NULL,
    FOREIGN KEY (created_by) REFERENCES users(user_id)
);


-- =====================================================================
-- 3. TOURS  (Tour Guide = Member 3, Traveller = Member 2)
-- =====================================================================

CREATE TABLE tours (
    tour_id  INT AUTO_INCREMENT PRIMARY KEY,
    guide_id INT NOT NULL,
    name     VARCHAR(60)  NOT NULL,
    city     VARCHAR(30)  NOT NULL,
    tag      ENUM('Nature', 'Beach', 'Adventure', 'Heritage') NOT NULL,
    days     TINYINT      NOT NULL,
    seats    TINYINT      NOT NULL,
    price    INT          NOT NULL,              -- taka per person
    level    ENUM('Easy', 'Medium', 'Tough') NOT NULL,
    summary  VARCHAR(200) NOT NULL,
    FOREIGN KEY (guide_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- A traveller's booking of a tour. ON DELETE RESTRICT: a tour that has
-- bookings cannot be deleted (api/tours.php answers 409 Conflict).
CREATE TABLE trips (
    trip_id      INT AUTO_INCREMENT PRIMARY KEY,
    traveller_id INT NOT NULL,
    tour_id      INT NOT NULL,
    start_date   DATE         NOT NULL,
    people       TINYINT      NOT NULL,
    phone        VARCHAR(11)  NOT NULL,
    note         VARCHAR(120) NOT NULL DEFAULT '',
    status       ENUM('Requested', 'Confirmed', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Requested',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (traveller_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (tour_id)      REFERENCES tours(tour_id) ON DELETE RESTRICT
);

CREATE TABLE itinerary_items (
    item_id    INT AUTO_INCREMENT PRIMARY KEY,
    tour_id    INT NOT NULL,
    day_no     TINYINT      NOT NULL,
    start_time TIME         NOT NULL,
    activity   VARCHAR(100) NOT NULL,
    FOREIGN KEY (tour_id) REFERENCES tours(tour_id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    review_id    INT AUTO_INCREMENT PRIMARY KEY,
    tour_id      INT NOT NULL,
    traveller_id INT NOT NULL,
    stars        TINYINT      NOT NULL,          -- 1 to 5
    comment      VARCHAR(300) NOT NULL,
    reply        VARCHAR(300) NOT NULL DEFAULT '',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id)      REFERENCES tours(tour_id) ON DELETE CASCADE,
    FOREIGN KEY (traveller_id) REFERENCES users(user_id) ON DELETE CASCADE
);


-- =====================================================================
-- 4. STAYS AND TRANSPORT  (Service Provider = Member 4)
-- =====================================================================

CREATE TABLE rooms (
    room_id     INT AUTO_INCREMENT PRIMARY KEY,
    provider_id INT NOT NULL,
    title       VARCHAR(50) NOT NULL,
    room_type   ENUM('Standard', 'Deluxe', 'Suite', 'Cottage') NOT NULL,
    price       INT         NOT NULL,            -- taka per night
    max_guests  TINYINT     NOT NULL,
    facilities  VARCHAR(80) NOT NULL DEFAULT '', -- e.g. "AC, WiFi, Sea View"
    status      ENUM('Open', 'Closed') NOT NULL DEFAULT 'Open',
    FOREIGN KEY (provider_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE room_requests (
    request_id   INT AUTO_INCREMENT PRIMARY KEY,
    room_id      INT NOT NULL,
    traveller_id INT NOT NULL,
    check_in     DATE    NOT NULL,
    nights       TINYINT NOT NULL,
    guests       TINYINT NOT NULL,
    status       ENUM('Waiting', 'Accepted', 'Declined') NOT NULL DEFAULT 'Waiting',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id)      REFERENCES rooms(room_id) ON DELETE CASCADE,
    FOREIGN KEY (traveller_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Room Calendar: a night the provider closed by hand.
-- The PRIMARY KEY of two columns stops the same night twice.
CREATE TABLE blocked_nights (
    room_id INT  NOT NULL,
    night   DATE NOT NULL,
    PRIMARY KEY (room_id, night),
    FOREIGN KEY (room_id) REFERENCES rooms(room_id) ON DELETE CASCADE
);

CREATE TABLE buses (
    bus_id       INT AUTO_INCREMENT PRIMARY KEY,
    provider_id  INT NOT NULL,
    name         VARCHAR(40) NOT NULL,
    route        VARCHAR(60) NOT NULL,
    travel_date  DATE        NOT NULL,
    depart_time  TIME        NOT NULL,
    fare         INT         NOT NULL,
    total_seats  TINYINT     NOT NULL DEFAULT 20,
    FOREIGN KEY (provider_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- One sold seat. The PRIMARY KEY stops the same seat being sold twice.
CREATE TABLE seat_bookings (
    bus_id         INT NOT NULL,
    seat_no        TINYINT     NOT NULL,
    passenger_name VARCHAR(60) NOT NULL,
    phone          VARCHAR(11) NOT NULL,
    booked_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (bus_id, seat_no),
    FOREIGN KEY (bus_id) REFERENCES buses(bus_id) ON DELETE CASCADE
);


-- =====================================================================
-- 5. TRAVELLER TOOLS  (Member 2)
-- =====================================================================

CREATE TABLE wishlist (
    wish_id      INT AUTO_INCREMENT PRIMARY KEY,
    traveller_id INT NOT NULL,
    place        VARCHAR(40) NOT NULL,
    country      VARCHAR(40) NOT NULL,
    stage        ENUM('Dream', 'Planned', 'Visited') NOT NULL DEFAULT 'Dream',
    FOREIGN KEY (traveller_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Expense Splitter: the friends of one traveller's group
CREATE TABLE friends (
    friend_id    INT AUTO_INCREMENT PRIMARY KEY,
    traveller_id INT NOT NULL,
    name         VARCHAR(30) NOT NULL,
    FOREIGN KEY (traveller_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE expenses (
    expense_id   INT AUTO_INCREMENT PRIMARY KEY,
    traveller_id INT NOT NULL,
    title        VARCHAR(50) NOT NULL,
    amount       INT         NOT NULL,
    paid_by      INT         NOT NULL,           -- the friend who paid
    FOREIGN KEY (traveller_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (paid_by)      REFERENCES friends(friend_id) ON DELETE CASCADE
);

-- Currency Converter: how many taka one unit costs
CREATE TABLE currency_rates (
    code CHAR(3) PRIMARY KEY,
    name VARCHAR(30)   NOT NULL,
    taka DECIMAL(8, 2) NOT NULL
);


-- =====================================================================
-- 6. ACTIVITY LOG  (Leader, Day 5)
-- =====================================================================

CREATE TABLE activity_log (
    log_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NULL,                         -- NULL = a visitor (sign up)
    action     VARCHAR(150) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);


-- =====================================================================
-- SAMPLE DATA
-- =====================================================================

INSERT INTO users (user_id, full_name, username, email, phone, birth_date, password_hash, role, status, created_at) VALUES
(1,  'B M NIHAD ALIM',         'admin',        'admin@travestro.com',  '01700000001', '2002-03-14', '$2y$10$5amPAVfzh/8QCXiQQcy1dOJqP5BqKE8Zd/EOFwN2EjJdfnHfbiTBa', 'Admin',     'Active',   NOW() - INTERVAL 150 DAY),
(2,  'MOHAMMAD AQIL SHAFIYEE', 'traveler',     'aqil@mail.com',        '01711000001', '2003-06-02', '$2y$10$zR9myxUmrrUHJ7US90Z48uqbTFZA4Sjp/4UXrEd03V4fTLmSXG/ce', 'Traveller', 'Active',   NOW() - INTERVAL 108 DAY),
(3,  'TARANNUM AFRIN AFIA',    'tarannum',     'tarannum@mail.com',    '01811000002', '2003-01-25', '$2y$10$CTUDhqDQmytdzdmLqp90MOYYzJDC6QWai0odRkP1QjOesuA5dRUOC', 'Traveller', 'Active',   NOW() - INTERVAL 100 DAY),
(4,  'KARIMA KHATUN',          'guide',        'karima@mail.com',      '01911000003', '1994-09-10', '$2y$10$tuy2pVuOraPdArYKTih65.vAmsEz1oW0/DZ4pcduwuK8xCmIIhIrq', 'Guide',     'Active',   NOW() - INTERVAL 135 DAY),
(5,  'MEHEDI HASAN',           'mehedi_guide', 'mehedi@mail.com',      '01611000004', '1998-12-01', '$2y$10$tuy2pVuOraPdArYKTih65.vAmsEz1oW0/DZ4pcduwuK8xCmIIhIrq', 'Guide',     'Pending',  NOW() - INTERVAL 3 DAY),
(6,  'Royal Beach Resort',     'provider',     'royalbeach@mail.com',  '01511000005', NULL,         '$2y$10$TBgruEx4Ljs58Z4Fk1lX2.XBQf8sBZEBV89crUxDgvrM5fw.CiTT6', 'Provider',  'Active',   NOW() - INTERVAL 130 DAY),
(7,  'White Orchid',           'whiteorchid',  'whiteorchid@mail.com', '01311000006', NULL,         '$2y$10$TBgruEx4Ljs58Z4Fk1lX2.XBQf8sBZEBV89crUxDgvrM5fw.CiTT6', 'Provider',  'Pending',  NOW() - INTERVAL 2 DAY),
(8,  'Farhan Kabir',           'farhan',       'farhan@mail.com',      '01722000007', '2001-04-18', '$2y$10$zR9myxUmrrUHJ7US90Z48uqbTFZA4Sjp/4UXrEd03V4fTLmSXG/ce', 'Traveller', 'Active',   NOW() - INTERVAL 90 DAY),
(9,  'Lamia Sultana',          'lamia',        'lamia@mail.com',       '01822000008', '2000-08-30', '$2y$10$zR9myxUmrrUHJ7US90Z48uqbTFZA4Sjp/4UXrEd03V4fTLmSXG/ce', 'Traveller', 'Active',   NOW() - INTERVAL 80 DAY),
(10, 'Nusrat Jahan',           'nusrat',       'nusrat@mail.com',      '01922000009', '2002-11-11', '$2y$10$zR9myxUmrrUHJ7US90Z48uqbTFZA4Sjp/4UXrEd03V4fTLmSXG/ce', 'Traveller', 'Active',   NOW() - INTERVAL 60 DAY),
(11, 'Coxs Surf Club',         'coxsurf',      'coxsurf@mail.com',     '01522000010', NULL,         '$2y$10$TBgruEx4Ljs58Z4Fk1lX2.XBQf8sBZEBV89crUxDgvrM5fw.CiTT6', 'Provider',  'Rejected', NOW() - INTERVAL 50 DAY);

INSERT INTO travellers (user_id, home_city, trip_types) VALUES
(2,  'Dhaka',      'Nature, Beach'),
(3,  'Chattogram', 'Heritage'),
(8,  'Sylhet',     'Beach'),
(9,  'Khulna',     'Adventure'),
(10, 'Dhaka',      'Nature');

INSERT INTO guides (user_id, licence_no, years_exp, region, languages) VALUES
(4, 'TG-10234', 8, 'Sylhet division',        'Bangla, English'),
(5, 'TG-20456', 3, 'Chattogram hill tracts', 'Bangla');

INSERT INTO providers (user_id, trade_no, offer_type, address) VALUES
(6,  'TRD-482910', 'Both',  'Kolatoli Road, Cox''s Bazar'),
(7,  'TRD-559031', 'Hotel', 'Radhanagar, Sreemangal'),
(11, 'TRD-300112', 'Hotel', 'Laboni Point, Cox''s Bazar');

INSERT INTO decisions (user_id, admin_id, decision, reason, decided_at) VALUES
(11, 1, 'Rejected', 'Trade licence number could not be verified.', NOW() - INTERVAL 47 DAY);

INSERT INTO tickets (user_id, subject, message, priority, status, created_at) VALUES
(3, 'Refund for a cancelled trip', 'My Rangamati trip was cancelled by rain. When will I get my money back?', 'High',   'Open',        NOW() - INTERVAL 11 DAY),
(4, 'Cannot change tour photo',    'The photo option is not showing on my tour card.',                       'Low',    'In Progress', NOW() - INTERVAL 13 DAY),
(6, 'Wrong payout amount',         'October payout is 2,000 taka less than my records.',                     'Medium', 'Open',        NOW() - INTERVAL 14 DAY),
(2, 'Change travel date',          'Please move my Tea Garden trip one week later.',                         'Medium', 'Resolved',    NOW() - INTERVAL 19 DAY);

INSERT INTO promo_codes (code, percent, starts_on, ends_on, note, created_by) VALUES
('WINTER25',  25, CURDATE() - INTERVAL 44 DAY,  CURDATE() + INTERVAL 33 DAY,  'Winter season offer', 1),
('EIDJOY10',  10, CURDATE() - INTERVAL 211 DAY, CURDATE() - INTERVAL 182 DAY, 'Eid holiday offer',   1),
('NEWYEAR15', 15, CURDATE() - INTERVAL 4 DAY,   CURDATE() + INTERVAL 7 DAY,   'New year week',       1);

INSERT INTO tours (tour_id, guide_id, name, city, tag, days, seats, price, level, summary) VALUES
(1, 4, 'Tea Garden Trails',       'Sreemangal',   'Nature',    2, 14, 6500,  'Easy',   'Walk through tea estates, Lawachara forest and taste the seven-layer tea.'),
(2, 4, 'Coral Island Escape',     'Saint Martin', 'Beach',     3, 18, 9800,  'Easy',   'Ship ride from Teknaf, coral beach, Chera Dwip cycling and a seafood night.'),
(3, 4, 'Hill Tracks Explorer',    'Bandarban',    'Adventure', 4, 10, 11500, 'Tough',  'Nilgiri, Boga Lake and a full-day trek with a local Bawm family stay.'),
(4, 4, 'Mangrove Boat Safari',    'Sundarbans',   'Nature',    3, 12, 13500, 'Medium', 'Three days on a launch boat, Kotka beach, deer spotting and canal rides.'),
(5, 4, 'Old Dhaka Heritage Walk', 'Dhaka',        'Heritage',  1, 20, 2200,  'Easy',   'Lalbagh Fort, Ahsan Manzil, Armenian Church and a street food finish.'),
(6, 4, 'Lake and Tribal Culture', 'Rangamati',    'Heritage',  2, 15, 7200,  'Medium', 'Kaptai Lake by boat, the hanging bridge and the tribal museum.');

INSERT INTO trips (traveller_id, tour_id, start_date, people, phone, note, status) VALUES
(2,  1, CURDATE() - INTERVAL 75 DAY, 2, '01711000001', 'Window seat on the train please', 'Completed'),
(2,  3, CURDATE() + INTERVAL 10 DAY, 4, '01711000001', '',                                'Requested'),
(2,  2, CURDATE() + INTERVAL 21 DAY, 2, '01711000001', 'Need a vegetarian meal',          'Requested'),
(2,  4, CURDATE() - INTERVAL 105 DAY, 3, '01711000001', '',                               'Completed'),
(3,  1, CURDATE() + INTERVAL 14 DAY, 3, '01811000002', '',                                'Confirmed'),
(3,  6, CURDATE() - INTERVAL 85 DAY, 2, '01811000002', '',                                'Completed'),
(8,  2, CURDATE() - INTERVAL 60 DAY, 2, '01722000007', '',                                'Completed'),
(9,  3, CURDATE() - INTERVAL 52 DAY, 1, '01822000008', '',                                'Completed');

INSERT INTO itinerary_items (tour_id, day_no, start_time, activity) VALUES
(1, 1, '08:00', 'Pick-up from Sreemangal railway station'),
(1, 1, '11:00', 'Guided walk in Lawachara National Park'),
(1, 1, '17:00', 'Seven-layer tea at Nilkantha cabin'),
(1, 2, '09:00', 'Tea factory visit and garden photo walk'),
(3, 1, '07:30', 'Jeep ride from Bandarban town to Ruma');

INSERT INTO reviews (tour_id, traveller_id, stars, comment, reply, created_at) VALUES
(1, 2, 5, 'Karima Apu knew every corner of the tea garden. Loved it!', 'Thank you Aqil! Come back in the rainy season.', NOW() - INTERVAL 72 DAY),
(4, 2, 4, 'Great boat and food. The cabin was a bit small.',           '', NOW() - INTERVAL 100 DAY),
(6, 3, 3, 'Nice lake, but we waited two hours for the boat.',          '', NOW() - INTERVAL 82 DAY),
(2, 8, 5, 'Best beach trip of my life, very well planned.',            '', NOW() - INTERVAL 56 DAY),
(3, 9, 2, 'Day two felt too rushed for beginners.',                    '', NOW() - INTERVAL 49 DAY);

INSERT INTO rooms (room_id, provider_id, title, room_type, price, max_guests, facilities, status) VALUES
(1, 6, 'Ocean View Deluxe', 'Deluxe',   6500, 2, 'AC, WiFi, Sea View', 'Open'),
(2, 6, 'Family Suite',      'Suite',    9800, 5, 'AC, WiFi, Kitchen',  'Open'),
(3, 6, 'Budget Twin',       'Standard', 3200, 2, 'WiFi',               'Open'),
(4, 6, 'Garden Cottage',    'Cottage',  5400, 3, 'AC, Garden',         'Closed');

INSERT INTO room_requests (room_id, traveller_id, check_in, nights, guests, status) VALUES
(1, 2,  CURDATE() + INTERVAL 10 DAY, 2, 2, 'Waiting'),
(2, 3,  CURDATE() + INTERVAL 18 DAY, 3, 6, 'Waiting'),
(3, 10, CURDATE() + INTERVAL 3 DAY,  1, 2, 'Accepted'),
(4, 8,  CURDATE() + INTERVAL 5 DAY,  2, 2, 'Waiting'),
(1, 9,  CURDATE() - INTERVAL 4 DAY,  1, 1, 'Declined');

INSERT INTO blocked_nights (room_id, night) VALUES
(2, CURDATE() + INTERVAL 2 DAY),
(4, CURDATE() + INTERVAL 1 DAY);

INSERT INTO buses (bus_id, provider_id, name, route, travel_date, depart_time, fare, total_seats) VALUES
(1, 6, 'Green Line Volvo', 'Dhaka to Cox''s Bazar',   CURDATE() + INTERVAL 1 DAY, '22:30', 2200, 20),
(2, 6, 'Hill Express',     'Dhaka to Bandarban',      CURDATE() + INTERVAL 2 DAY, '21:00', 1500, 20),
(3, 6, 'Sea Pearl Ship',   'Teknaf to Saint Martin',  CURDATE() + INTERVAL 3 DAY, '09:30', 1200, 20);

INSERT INTO seat_bookings (bus_id, seat_no, passenger_name, phone) VALUES
(1, 1,  'Rafiq Islam',   '01711223344'),
(1, 2,  'Rafiq Islam',   '01711223344'),
(1, 5,  'Sumaiya Akter', '01822334455'),
(1, 6,  'Sumaiya Akter', '01822334455'),
(1, 9,  'Tanvir Hasan',  '01933445566'),
(1, 14, 'Jannat Ara',    '01644556677'),
(2, 3,  'Arif Hossain',  '01755667788'),
(2, 4,  'Arif Hossain',  '01755667788'),
(2, 7,  'Mitu Rahman',   '01866778899');

INSERT INTO wishlist (traveller_id, place, country, stage) VALUES
(2, 'Cappadocia',   'Turkey',     'Dream'),
(2, 'Bali',         'Indonesia',  'Dream'),
(2, 'Kathmandu',    'Nepal',      'Planned'),
(2, 'Sajek Valley', 'Bangladesh', 'Planned'),
(2, 'Darjeeling',   'India',      'Visited');

INSERT INTO friends (friend_id, traveller_id, name) VALUES
(1, 2, 'Nihad'),
(2, 2, 'Tarannum'),
(3, 2, 'Aqil');

INSERT INTO expenses (traveller_id, title, amount, paid_by) VALUES
(2, 'Hotel (2 nights)', 6000, 3),
(2, 'Seafood dinner',   1800, 2),
(2, 'Boat ride',        1200, 1);

INSERT INTO currency_rates (code, name, taka) VALUES
('BDT', 'Bangladeshi Taka',  1),
('USD', 'US Dollar',         122),
('EUR', 'Euro',              132),
('GBP', 'British Pound',     155),
('INR', 'Indian Rupee',      1.45),
('MYR', 'Malaysian Ringgit', 27.5),
('THB', 'Thai Baht',         3.6),
('AED', 'UAE Dirham',        33);

INSERT INTO activity_log (user_id, action, created_at) VALUES
(1, 'Rejected the provider account Coxs Surf Club', NOW() - INTERVAL 47 DAY),
(1, 'Added the promo code WINTER25',                NOW() - INTERVAL 44 DAY),
(NULL, 'New guide account mehedi_guide signed up',  NOW() - INTERVAL 3 DAY),
(NULL, 'New provider account whiteorchid signed up', NOW() - INTERVAL 2 DAY);
