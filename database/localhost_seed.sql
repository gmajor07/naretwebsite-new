CREATE TABLE IF NOT EXISTS service_features (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    display_order INT(11) DEFAULT 0,
    is_featured TINYINT(4) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS services_detail (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    image_path VARCHAR(255) NOT NULL,
    badge_text VARCHAR(50) DEFAULT NULL,
    category VARCHAR(50) DEFAULT NULL,
    display_order INT(11) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS recent_works (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    image_path VARCHAR(255) NOT NULL,
    social_links LONGTEXT DEFAULT NULL,
    display_order INT(11) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    PRIMARY KEY (id)
);

INSERT INTO service_features (id, title, description, image_path, display_order, is_featured)
VALUES
    (9, 'Experienced', 'With over 5 years of hands-on experience, we specialize in reliable and efficient miscellaneous port services tailored to your cargo needs.', 'assets/img/services/carousel_681c695c639e7.jpg', 1, 1),
    (10, 'Price Oriented', 'We offer competitive and negotiable pricing across all our services to ensure affordability for every client.', 'assets/img/services/carousel_6820a348a8714.jpg', 2, 1),
    (11, 'Creativity', 'We apply smart, practical, and creative solutions to meet our clients'' needs with flexibility and innovation.', 'assets/img/services/carousel_6820a5dc2999b.jpg', 3, 1),
    (12, 'Safe & Sceure', 'Your cargo''s safety is our priority. We maintain high standards to ensure secure handling at every stage.', 'assets/img/services/carousel_6820a8e20fa0f.png', 4, 1),
    (13, '24/7 Support', 'We''re here for you around the clock-reach out anytime for assistance with cleanliness, labour, and cargo-related services.', 'assets/img/services/carousel_6820a975ab50e.jpg', 5, 1)
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    image_path = VALUES(image_path),
    display_order = VALUES(display_order),
    is_featured = VALUES(is_featured);

INSERT INTO services_detail (id, title, description, image_path, badge_text, category, display_order, is_active)
VALUES
    (9, 'PORT CASUAL LABOUR SERVICES', 'We provide reliable casual port labourers to assist with loading and unloading cargo at the port. Our workers offer strong hands and hard work to help move goods quickly and efficiently in time. Whether it''s shifting bags, boxes, or heavy items, our team supports your operations with dedication.', 'assets/img/services/carousel_6820a9c8b461b.jpg', 'Check for it', 'Cargo handling', 1, 1),
    (10, 'GARDEN AND PLAY PARKS SERVICES', 'Naret Company limited introduce Naret Garden & Play Park as your go-to space for unforgettable outdoor events and family fun. Whether you''re planning a wedding, birthday party, corporate event, or a casual gathering, our beautifully maintained garden offers a perfect venue. For kids, our exciting play park features attractions like a colorful jumping castle, creating a safe and joyful space for play and celebration.', 'assets/img/services/carousel_6821c162c1194.png', 'Check for it', 'Events & Recreation', 2, 1),
    (11, 'PAPER LINING SERVICES', 'We provide paper lining services for containers and storage areas to protect goods from moisture, dust, and direct contact with container walls. Our high-quality lining paper helps create a clean barrier that reduces the risk of contamination or damage during transport or storage. Ideal for exporters and warehouse operators, our paper lining ensures your products stay safe and well-preserved throughout the logistics process.', 'assets/img/services/carousel_681f1dd604ea1.jpg', 'Check for it', 'Packaging solutions', 3, 1),
    (12, 'GENERAL CLEANLINESS', 'Naret Company offers affordable and reliable cleaning services for homes and offices. Whether you need regular cleaning or a one-time deep clean, our team is ready to make your space shine. We handle dusting, mopping, sanitizing, and waste removal-ensuring your environment stays fresh, hygienic, and comfortable.', 'assets/img/services/carousel_681f0ee3447cc.jpg', 'Check for it', 'Professional cleaning solutions', 4, 1),
    (13, 'DRY BAG SUPPLY', 'We supply high-performance dry bags, designed for use in shipping containers. Our dry bags effectively absorb moisture, helping to prevent mold, rust, and spoilage during transportation and storage. Ideal for protecting goods such as electronics, textiles, machinery, and food products, our container dry bags offer a reliable solution to moisture control.', 'assets/img/services/carousel_6821c3d84673e.jpeg', 'Check for it', 'Cargo protection', 5, 1),
    (14, 'FUMIGATION SERVICES', 'We offer reliable and comprehensive fumigation services tailored to protect your space from harmful pests and insects. Whether it''s a residential home, office space, warehouse (go-down), or shipping container, our expert team uses safe and effective methods to eliminate infestations and ensure a clean, pest-free environment. We are committed to delivering high standards of hygiene and safety using environmentally friendly and approved fumigants.', 'assets/img/services/carousel_6821c21a53a8b.png', 'Check for it', 'Pest control', 6, 1)
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    image_path = VALUES(image_path),
    badge_text = VALUES(badge_text),
    category = VALUES(category),
    display_order = VALUES(display_order),
    is_active = VALUES(is_active);

INSERT INTO recent_works (id, title, description, image_path, social_links, display_order, is_active)
VALUES
    (9, 'Fumigation', 'Inspect buildings and outside areas for pest infestation, and spray chemical treatments to kill insects, rodents and other pests.', 'assets/img/works/carousel_6821c5470ed86.jpeg', '[]', 1, 1),
    (10, 'Cargo Handling', 'We provide dockworkers for the loading and offloading of cargo at ports. Our team ensures goods are handled safely and efficiently, meeting all logistics and shipping standards.', 'assets/img/works/carousel_6821c56ad46ed.jpeg', '[]', 2, 1),
    (11, 'Garden & Play park', 'Going beyond logistics, Naret Company creates vibrant and family-friendly spaces. Our garden and playpark services including kids jumping castle and movable swimming pool are designed to provide safe, enjoyable, and refreshing environments for children and adults alike.', 'assets/img/works/carousel_6821c59138e06.jpeg', '[]', 3, 1),
    (12, 'Paper Lining', 'We offer container paper lining services, designed to protect your cargo from moisture, dust, and damage during storage and transport. Our commitment to quality service and customer satisfaction makes us a trusted partner in cargo logistics.', 'assets/img/works/carousel_6821c5ac06734.jpeg', '[]', 4, 1),
    (13, 'General Cleanness', 'Cleaning the work spaces, including restrooms; emptying trash bins, cleaning windows, and dusting furniture.', 'assets/img/works/carousel_6821c5d08adda.jpg', '[]', 5, 1),
    (14, 'Dry Bag Supply', 'We support cargo protection with dry bag supply services that reduce moisture damage inside containers during storage and transportation.', 'assets/img/works/carousel_6821c611558d2.jpg', '[]', 6, 1)
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    image_path = VALUES(image_path),
    social_links = VALUES(social_links),
    display_order = VALUES(display_order),
    is_active = VALUES(is_active);
