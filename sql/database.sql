-- 1. users table
users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user','worker','admin') DEFAULT 'user',
    status ENUM('active','inactive','pending') DEFAULT 'pending',
    profile_image VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)

-- 2. wildlife_sightings table
wildlife_sightings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT FOREIGN KEY REFERENCES users(id),
    animal_name VARCHAR(100),
    species VARCHAR(100),
    location VARCHAR(255),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    description TEXT,
    image_path VARCHAR(255),
    sighting_date DATETIME,
    status ENUM('pending','verified','rejected') DEFAULT 'pending',
    worker_id INT FOREIGN KEY REFERENCES users(id),
    verified_at TIMESTAMP,
    created_at TIMESTAMP
)

-- 3. tasks table (for workers)
tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assigned_to INT FOREIGN KEY REFERENCES users(id),
    assigned_by INT FOREIGN KEY REFERENCES users(id),
    title VARCHAR(200),
    description TEXT,
    type ENUM('verification','rescue','survey','other'),
    priority ENUM('low','medium','high','urgent'),
    status ENUM('pending','in_progress','completed','cancelled'),
    related_sighting_id INT FOREIGN KEY REFERENCES wildlife_sightings(id),
    deadline DATE,
    completed_at TIMESTAMP,
    created_at TIMESTAMP
)

-- 4. contact_messages table
contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    email VARCHAR(100),
    subject VARCHAR(200),
    message TEXT,
    status ENUM('unread','read','replied') DEFAULT 'unread',
    created_at TIMESTAMP
)

-- 5. blog_posts table
blog_posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200),
    content TEXT,
    author_id INT FOREIGN KEY REFERENCES users(id),
    image_path VARCHAR(255),
    views INT DEFAULT 0,
    status ENUM('draft','published') DEFAULT 'draft',
    published_at TIMESTAMP,
    created_at TIMESTAMP
)