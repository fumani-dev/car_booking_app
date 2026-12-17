CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_iNCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    type VARCHAR(100) NOT NULL,
    seats INT NOT NULL,
    price_per_day DECIMAL (8, 2) NOT NULL,
    total_cars INT NOT NULL,
    available_cars INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'client'
) ENGINE=InnoDB;

-- Local demo accounts only. Remove before deploying publicly.
INSERT IGNORE INTO users (username, email, password, role) VALUES
    ('admin', 'admin@test.com', '$2y$12$RbZMr48bAHm7nFSXiM.j/OKIRoXwMCQdhuSfVeaNns...dJrf1ZBm', 'admin'),
    ('demo', 'demo@test.com', '$2y$12$gr5og06oEPVbtddl7RRX0eAml1pb5KHP2pndAQO6G.Fh7W0OVlTHe', 'client');

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    return_date DATE NOT NULL,
    returned_at DATETIME NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    booked_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO cars (name, description, type, seats, price_per_day, total_cars, available_cars) VALUES
    ('VW Tiguan', 'The five-seat Tiguan gives families a raised view of the road and a separate space behind the rear seats for bags. It suits a weekend in the Lowveld with a mix of town driving and longer stretches on the highway.', 'SUV', 5, 850.00, 5, 5),
    ('Toyota Corolla', 'The Corolla is a five-seat sedan with a separate boot that keeps suitcases out of the passenger cabin. It is a practical choice for airport pickups and business trips around Nelspruit.', 'Sedan', 5, 600.00, 3, 3),
    ('Toyota Quantum', 'With ten seats including the driver, the Quantum can carry a small tour group in one vehicle. For airport transfers with a full group, check how many suitcases will fit before you book.', 'Van', 10, 1200.00, 2, 2),
    ('Toyota Hilux', 'This five-seat Hilux has room for a crew in the cab and an open load bed for tools or camping gear. Bring a cover if your equipment needs protection from the weather.', 'Pickup', 5, 1000.00, 4, 4),
    ('Volkswagen Polo', 'The Polo combines five seats with a short hatchback body that fits neatly into tight parking spaces. The rear hatch makes it easy to load shopping or a couple of overnight bags.', 'Hatchback', 5, 500.00, 5, 5),
    ('Toyota Fortuner', 'The Fortuner seats seven across three rows, making it a good fit for a family holiday. With fewer passengers, you can fold the rear seats to make more room for luggage.', 'SUV', 7, 1100.00, 3, 3),
    ('Suzuki Swift', 'The Swift is a compact five-seat hatchback for short trips around town. Its small footprint is especially handy for a solo traveller or couple moving between busy streets and crowded car parks.', 'Hatchback', 5, 450.00, 4, 4),
    ('Ford Ranger', 'This two-seat Ranger pairs a cab for the driver and one passenger with a dedicated load bed. It suits a two-person team carrying bulky supplies between job sites.', 'Pickup', 2, 1050.00, 3, 3),
    ('Toyota Corolla Cross', 'The Corolla Cross is a five-seat crossover with a higher seating position than the Corolla sedan. Its wide rear hatch makes it easy to load a pushchair or groceries on family outings.', 'SUV', 5, 750.00, 3, 3);
