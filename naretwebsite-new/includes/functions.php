<?php
function tableExists($tableName) {
    global $conn;

    static $cache = [];

    if (isset($cache[$tableName])) {
        return $cache[$tableName];
    }

    $escapedTable = $conn->real_escape_string($tableName);
    $result = $conn->query("SHOW TABLES LIKE '{$escapedTable}'");
    $cache[$tableName] = $result && $result->num_rows > 0;

    return $cache[$tableName];
}

function normalizeImagePath($path, $fallback = 'img/logo.png') {
    if (empty($path)) {
        return $fallback;
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    $normalizedPath = ltrim(str_replace('../', '', str_replace('\\', '/', trim($path))), '/');
    $absolutePath = dirname(__DIR__) . '/' . $normalizedPath;

    return file_exists($absolutePath) ? $normalizedPath : $fallback;
}

function normalizeImageRows(array $rows, $fallbackImage) {
    foreach ($rows as &$row) {
        $row['image_path'] = normalizeImagePath($row['image_path'] ?? '', $fallbackImage);
    }

    return $rows;
}

function getFallbackHomeServiceFeatures() {
    return [
        [
            'title' => 'Experienced',
            'description' => 'With over 5 years of hands-on experience, we specialize in reliable and efficient miscellaneous port services tailored to your cargo needs.',
            'image_path' => 'assets/img/services/carousel_681c695c639e7.jpg',
        ],
        [
            'title' => 'Price Oriented',
            'description' => 'We offer competitive and negotiable pricing across all our services to ensure affordability for every client.',
            'image_path' => 'assets/img/services/carousel_6820a348a8714.jpg',
        ],
        [
            'title' => 'Creativity',
            'description' => 'We apply smart, practical, and creative solutions to meet our clients\' needs with flexibility and innovation.',
            'image_path' => 'assets/img/services/carousel_6820a5dc2999b.jpg',
        ],
        [
            'title' => 'Safe & Sceure',
            'description' => 'Your cargo\'s safety is our priority. We maintain high standards to ensure secure handling at every stage.',
            'image_path' => 'assets/img/services/carousel_6820a8e20fa0f.png',
        ],
        [
            'title' => '24/7 Support',
            'description' => 'We\'re here for you around the clock-reach out anytime for assistance with cleanliness, labour, and cargo-related services.',
            'image_path' => 'assets/img/services/carousel_6820a975ab50e.jpg',
        ],
    ];
}

function getFallbackDetailedServices() {
    return [
        [
            'title' => 'PORT CASUAL LABOUR SERVICES',
            'description' => 'We provide reliable casual port labourers to assist with loading and unloading cargo at the port. Our workers offer strong hands and hard work to help move goods quickly and efficiently in time. Whether it\'s shifting bags, boxes, or heavy items, our team supports your operations with dedication.',
            'image_path' => 'assets/img/services/carousel_6820a9c8b461b.jpg',
            'badge_text' => 'Check for it',
            'category' => 'Cargo handling',
        ],
        [
            'title' => 'GARDEN AND PLAY PARKS SERVICES',
            'description' => 'Naret Company limited introduce Naret Garden & Play Park as your go-to space for unforgettable outdoor events and family fun. Whether you\'re planning a wedding, birthday party, corporate event, or a casual gathering, our beautifully maintained garden offers a perfect venue.',
            'image_path' => 'assets/img/services/carousel_6821c162c1194.png',
            'badge_text' => 'Check for it',
            'category' => 'Events & Recreation',
        ],
        [
            'title' => 'PAPER LINING SERVICES',
            'description' => 'We provide paper lining services for containers and storage areas to protect goods from moisture, dust, and direct contact with container walls. Ideal for exporters and warehouse operators, our paper lining helps preserve cargo during transport and storage.',
            'image_path' => 'assets/img/services/carousel_681f1dd604ea1.jpg',
            'badge_text' => 'Check for it',
            'category' => 'Packaging solutions',
        ],
        [
            'title' => 'GENERAL CLEANLINESS',
            'description' => 'Naret Company offers affordable and reliable cleaning services for homes and offices. We handle dusting, mopping, sanitizing, and waste removal to keep your environment fresh, hygienic, and comfortable.',
            'image_path' => 'assets/img/services/carousel_681f0ee3447cc.jpg',
            'badge_text' => 'Check for it',
            'category' => 'Professional cleaning solutions',
        ],
        [
            'title' => 'DRY BAG SUPPLY',
            'description' => 'We supply high-performance dry bags designed for use in shipping containers, helping prevent mold, rust, and spoilage during transportation and storage.',
            'image_path' => 'assets/img/services/carousel_6821c3d84673e.jpeg',
            'badge_text' => 'Check for it',
            'category' => 'Cargo protection',
        ],
        [
            'title' => 'FUMIGATION SERVICES',
            'description' => 'We offer reliable and comprehensive fumigation services tailored to protect homes, offices, warehouses, and shipping containers from harmful pests and insects.',
            'image_path' => 'assets/img/services/carousel_6821c21a53a8b.png',
            'badge_text' => 'Check for it',
            'category' => 'Pest control',
        ],
    ];
}

function getFallbackRecentWorks() {
    return [
        [
            'title' => 'Fumigation',
            'description' => 'Inspect buildings and outside areas for pest infestation, and spray chemical treatments to kill insects, rodents and other pests.',
            'image_path' => 'assets/img/works/carousel_6821c5470ed86.jpeg',
            'social_links' => '[]',
        ],
        [
            'title' => 'Cargo Handling',
            'description' => 'We provide dockworkers for the loading and offloading of cargo at ports. Our team ensures goods are handled safely and efficiently, meeting all logistics and shipping standards.',
            'image_path' => 'assets/img/works/carousel_6821c56ad46ed.jpeg',
            'social_links' => '[]',
        ],
        [
            'title' => 'Garden & Play park',
            'description' => 'Going beyond logistics, Naret Company creates vibrant and family-friendly spaces through garden and playpark services designed for safe, enjoyable recreation.',
            'image_path' => 'assets/img/works/carousel_6821c59138e06.jpeg',
            'social_links' => '[]',
        ],
        [
            'title' => 'Paper Lining',
            'description' => 'We offer container paper lining services designed to protect cargo from moisture, dust, and damage during storage and transport.',
            'image_path' => 'assets/img/works/carousel_6821c5ac06734.jpeg',
            'social_links' => '[]',
        ],
        [
            'title' => 'General Cleanness',
            'description' => 'Cleaning the work spaces, including restrooms; emptying trash bins, cleaning windows, and dusting furniture.',
            'image_path' => 'assets/img/works/carousel_6821c5d08adda.jpg',
            'social_links' => '[]',
        ],
        [
            'title' => 'Dry Bag Supply',
            'description' => 'We support cargo protection with dry bag supply services that reduce moisture damage inside containers during storage and transportation.',
            'image_path' => 'assets/img/works/carousel_6821c611558d2.jpg',
            'social_links' => '[]',
        ],
    ];
}

function getHomeServiceFeatures() {
    global $conn;

    if (!tableExists('service_features')) {
        return normalizeImageRows(getFallbackHomeServiceFeatures(), 'img/logo.png');
    }

    try {
        $result = $conn->query("SELECT * FROM service_features ORDER BY display_order ASC, id ASC");
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

        if (!empty($rows)) {
            return normalizeImageRows($rows, 'img/logo.png');
        }
    } catch (Throwable $exception) {
        error_log('Error loading service_features: ' . $exception->getMessage());
    }

    return normalizeImageRows(getFallbackHomeServiceFeatures(), 'img/logo.png');
}

function getPageContent($page) {
    global $conn;
    $content = [];
    
    $query = "SELECT * FROM site_content WHERE page = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $page);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $rows = $result->fetch_all(MYSQLI_ASSOC);

    usort($rows, function ($left, $right) {
        return $right['id'] <=> $left['id'];
    });

    foreach ($rows as $row) {
        if (!isset($content[$row['section']])) {
            $content[$row['section']] = $row['content'];
        }

        if (!empty($row['title']) && !isset($content[$row['section'] . '_title'])) {
            $content[$row['section'] . '_title'] = $row['title'];
        }
    }
    
    return $content;
}

function getCarouselImages() {
    global $conn;
    $images = [];
    
    if (!tableExists('carousel_images')) {
        return [
            ['image_path' => normalizeImagePath('assets/img/carousel/carousel_681b6317e681b_1721684420_4558e80e0b8f8e8d1d0838a58e36b468.jpg', 'img/logo.png')],
            ['image_path' => normalizeImagePath('assets/img/carousel/carousel_682d9fe28f625.jpg', 'img/logo.png')],
        ];
    }

    $query = "SELECT * FROM carousel_images WHERE is_active = TRUE ORDER BY display_order ASC, id ASC";
    $result = $conn->query($query);
    
    while ($result && $row = $result->fetch_assoc()) {
        $row['image_path'] = normalizeImagePath($row['image_path'], 'img/logo.png');
        $images[] = $row;
    }
    
    return $images;
}

function getFeaturedServices() {
    global $conn;
    $services = [];
    
    $query = "SELECT * FROM services ORDER BY created_at DESC LIMIT 32";
    $result = $conn->query($query);
    
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
    
    return $services;
}



// Admin authentication functions
function adminLogin($username, $password) {
    global $conn;
    
    $query = "SELECT * FROM admin_users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // Update last login
            $updateQuery = "UPDATE admin_users SET last_login = NOW() WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("i", $admin['id']);
            $updateStmt->execute();
            
            return true;
        }
    }
    
    return false;
}

function getSectionContent($page, $section) {
    global $conn;
    
    $query = "SELECT title, content FROM site_content 
              WHERE page = ? AND section = ? 
              ORDER BY id DESC
              LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $page, $section);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc() ?? [];
}

function getSectionContentDeci($page, $section) {
    global $conn;
    
    $query = "SELECT title, content, description FROM deci WHERE page = ? AND section = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $page, $section);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = $result->fetch_assoc() ?? [];
    
    // Use description if content is empty
    if (empty($data['content']) && !empty($data['description'])) {
        $data['content'] = $data['description'];
    }
    
    return $data;
}



function getAboutPoints($aboutId = null) {
    global $conn;
    $points = [];
    
    try {
        // Modified query to actually use $aboutId if needed
        $query = "SELECT point_text, has_icon 
                 FROM about_points 
                 " . ($aboutId ? "WHERE about_id = ?" : "") . "
                 ORDER BY display_order";
        
        $stmt = $conn->prepare($query);
        
        // Only bind parameter if $aboutId is used
        if ($aboutId) {
            $stmt->bind_param("i", $aboutId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $points[] = $row;
        }
    } catch (Exception $e) {
        // Log error and return fallback content
        error_log("Error getting about points: " . $e->getMessage());
    }
    
    // Fallback content if no points found
    if (empty($points)) {
        $points = [
            [
                'point_text' => "Naret company limited satisfies client freight forwarding customs, example\nDry bag clearance consultation services, and Tax and accounting services", 
                'has_icon' => 1
            ],
            [
                'point_text' => "It's the only company you can rely on to do what you want\nno matter how big or small your cargo is, we as NARET COMPANY", 
                'has_icon' => 1
            ],
            [
                'point_text' => "LIMITED offers comprehensive local, east, and African services for import and export. so no matter whether you require freight forwarding customs", 
                'has_icon' => 1
            ]
        ];
    }
    
    return $points;
}


function getDetailedServices() {
    global $conn;
    $services = [];

    if (!tableExists('services_detail')) {
        return normalizeImageRows(getFallbackDetailedServices(), 'img/logo.png');
    }

    $query = "SELECT * FROM services_detail WHERE is_active = TRUE ORDER BY display_order ASC, id ASC";
    $result = $conn->query($query);
    
    while ($result && $row = $result->fetch_assoc()) {
        $row['image_path'] = normalizeImagePath($row['image_path'], 'img/logo.png');
        $services[] = $row;
    }

    return !empty($services) ? $services : normalizeImageRows(getFallbackDetailedServices(), 'img/logo.png');
}

function getDetailedServicesFumigation() {
    global $conn;
    $services = [];
    
    $query = "SELECT * FROM fumigation WHERE is_active = TRUE ORDER BY display_order";
    $result = $conn->query($query);
    
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
    
    return $services;
}
function getRecentWorks() {
    global $conn;
    $works = [];

    if (!tableExists('recent_works')) {
        return normalizeImageRows(getFallbackRecentWorks(), 'img/logo.png');
    }

    $query = "SELECT * FROM recent_works WHERE is_active = TRUE ORDER BY display_order ASC, id ASC LIMIT 6";
    $result = $conn->query($query);
    
    while ($result && $row = $result->fetch_assoc()) {
        $row['image_path'] = normalizeImagePath($row['image_path'], 'img/logo.png');
        $works[] = $row;
    }

    return !empty($works) ? $works : normalizeImageRows(getFallbackRecentWorks(), 'img/logo.png');
}

function getClients() {
    global $conn;
    $clients = [];

    if (!tableExists('clients')) {
        return $clients;
    }

    $query = "SELECT * FROM clients WHERE is_active = TRUE ORDER BY display_order ASC, id ASC";
    $result = $conn->query($query);
    
    while ($result && $row = $result->fetch_assoc()) {
        $row['image_path'] = normalizeImagePath($row['image_path'], 'img/logo.png');
        $clients[] = $row;
    }
    
    return $clients;
}

function getAllAboutImages() {
    global $conn;

    if (!tableExists('about_images')) {
        return [
            ['image_path' => normalizeImagePath('assets/img/about/about_1749725526.jpg', 'img/logo.png')],
        ];
    }

    $result = $conn->query("SELECT image_path FROM about_images ORDER BY is_active DESC, uploaded_at DESC");
    $images = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

    return normalizeImageRows($images, 'img/logo.png');
}

function getAllCtaImages() {
    global $conn;

    if (!tableExists('cta_images')) {
        return [];
    }

    $result = $conn->query("SELECT image_path FROM cta_images ORDER BY is_active DESC, uploaded_at DESC");
    $images = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

    return normalizeImageRows($images, 'img/logo.png');
}

function handleImageUpload($inputName, $targetDir) {
    // Check if file was uploaded without errors
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload failed or no file selected");
    }

    // Validate image type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $_FILES[$inputName]['tmp_name']);
    
    if (!in_array($mimeType, $allowedTypes)) {
        throw new Exception("Only JPG, PNG, and WEBP images are allowed");
    }

    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Generate unique filename
    $extension = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION);
    $filename = 'carousel_' . uniqid() . '.' . $extension;
    $targetPath = $targetDir . $filename;

    // Move uploaded file
    if (!move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetPath)) {
        throw new Exception("Failed to move uploaded file");
    }

    // Return web-accessible path (without ../)
    return str_replace('../', '', $targetPath); // Returns "assets/img/carousel/filename.jpg"
}


function trackVisitor() {
    global $conn;
    
    // Get visitor information
    $ip = $_SERVER['REMOTE_ADDR'];
    $userAgent = substr($_SERVER['HTTP_USER_AGENT'], 0, 255);
    $page = $_SERVER['REQUEST_URI'];
    
    // Check if this IP visited in the last hour (to avoid multiple counts)
    $stmt = $conn->prepare("SELECT id FROM website_visitors 
                           WHERE ip_address = ? 
                           AND visit_time > NOW() - INTERVAL 1 HOUR
                           LIMIT 1");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        // Record new visit
        $insert = $conn->prepare("INSERT INTO website_visitors 
                                 (ip_address, user_agent, page_visited) 
                                 VALUES (?, ?, ?)");
        $insert->bind_param("sss", $ip, $userAgent, $page);
        $insert->execute();
    }
}

function getTotalVisitors() {
    global $conn;
    $result = $conn->query("SELECT COUNT(DISTINCT ip_address) AS total_visitors FROM website_visitors");
    return $result->fetch_assoc()['total_visitors'];
}
function getTodayVisitors() {
    global $conn;
    $result = $conn->query("SELECT COUNT(DISTINCT ip_address) AS today_visitors 
                           FROM website_visitors 
                           WHERE DATE(visit_time) = CURDATE()");
    return $result->fetch_assoc()['today_visitors'];
}

function getHeaderContent($section = 'main') {
    global $conn; // Using your existing MySQLi connection
    
    $defaultContent = [
        'heading_text' => 'Find A <span class="text-primary">Best Services</span> In Miscellaneous Port Services',
        'paragraph_text' => 'The company is owned by Tanzania with good history, knowledge, experienced staff, and expertise in all operation.'
    ];
    
    try {
        $query = "SELECT heading_text, paragraph_text FROM header_content WHERE section_name = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $section);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return $defaultContent;
    } catch (Exception $e) {
        error_log("Error getting header content: " . $e->getMessage());
        return $defaultContent;
    }
}



function getFeaturedVideo() {
    global $conn;
    $sql = "SELECT * FROM videos WHERE is_featured = TRUE ORDER BY created_at DESC LIMIT 1";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function getVideos() {
    global $conn;
    $sql = "SELECT * FROM videos ORDER BY is_featured DESC, created_at DESC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}
