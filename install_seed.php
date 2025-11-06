<?php
require 'inc/config.php';
try {
    // check tables
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'"); $exists = $stmt->fetchColumn();
    if(!$exists){
        // import schema
        $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
        $pdo->exec($sql);
    }
    $stmt = $pdo->query('SELECT COUNT(*) FROM users');
    $c = $stmt->fetchColumn();
    if($c > 0){
        echo 'Seed already ran (users exist).';
        exit;
    }
    // create users
    $users = [
        ['Admin','admin@example.com','1234','admin'],
        ['Seller','seller@example.com','1234','seller'],
        ['User','user@example.com','1234','user'],
    ];
    $ins = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
    foreach($users as $u){
        $ins->execute([$u[0], $u[1], password_hash($u[2], PASSWORD_DEFAULT), $u[3]]);
    }
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?'); $stmt->execute(['seller@example.com']); $seller_user_id = $stmt->fetchColumn();
    if($seller_user_id){
        $pdo->prepare('INSERT INTO sellers (user_id,shop_name,description,approved) VALUES (?,?,?,1)')->execute([$seller_user_id,'Nayxixi Shop','ร้านตัวอย่าง Nayxixi',1]);
        $seller_id = $pdo->lastInsertId();
        $phones = [
            ['iPhone 15 Pro','iPhone 15 Pro - 128GB',36900,10,'assets/img/phone1.jpg'],
            ['Samsung Galaxy S24 Ultra','Samsung S24 Ultra - 256GB',42900,8,'assets/img/phone2.jpg'],
            ['Xiaomi 14','Xiaomi 14 - 256GB',25900,12,'assets/img/phone3.jpg'],
            ['OPPO Reno 12','OPPO Reno 12 - 256GB',23900,5,'assets/img/phone4.jpg'],
            ['Vivo V30','Vivo V30 - 256GB',21900,7,'assets/img/phone5.jpg'],
            ['Google Pixel 8','Pixel 8 - 128GB',24900,6,'assets/img/phone6.jpg'],
            ['OnePlus 12','OnePlus 12 - 256GB',27900,9,'assets/img/phone7.jpg'],
            ['Motorola Edge','Motorola Edge - 256GB',19900,4,'assets/img/phone8.jpg'],
            ['Asus ROG Phone 8','ROG Phone 8 - gaming',35900,3,'assets/img/phone9.jpg'],
            ['Sony Xperia 1 V','Xperia 1 V - camera pro',41900,2,'assets/img/phone10.jpg'],
        ];
        $pstmt = $pdo->prepare('INSERT INTO products (seller_id,title,description,price,stock,image,published) VALUES (?,?,?,?,?,?,1)');
        foreach($phones as $ph){ $pstmt->execute([$seller_id,$ph[0],$ph[1],$ph[2],$ph[3],$ph[4]]); }
    }
    echo 'Seed complete. Accounts:\nAdmin admin@example.com / 1234\nSeller seller@example.com / 1234\nUser user@example.com / 1234';
} catch(Exception $e){
    echo 'Error: ' . $e->getMessage();
}
