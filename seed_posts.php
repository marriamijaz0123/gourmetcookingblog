<?php

require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;

$db = (new Database())->connect();

// Get the admin user ID
$stmt = $db->query("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
$admin = $stmt->fetch();
$adminId = $admin ? $admin['id'] : 1;

$posts = [
    [
        'title' => 'Fluffy Blueberry Pancakes',
        'slug' => 'fluffy-blueberry-pancakes',
        'content' => 'There is nothing quite like a stack of fluffy pancakes on a Sunday morning. These are loaded with fresh blueberries and drizzled with pure maple syrup. The secret is not to overmix the batter!',
        'image' => '/assets/images/pancakes.png'
    ],
    [
        'title' => 'Classic Italian Carbonara',
        'slug' => 'classic-italian-carbonara',
        'content' => 'Forget the cream! Real Italian carbonara uses eggs, Pecorino Romano, and guanciale to create a silky, rich sauce that clings to every strand of spaghetti. Simple, rustic, and absolutely delicious.',
        'image' => '/assets/images/carbonara.png'
    ],
    [
        'title' => 'Elegant French Macarons',
        'slug' => 'elegant-french-macarons',
        'content' => 'Master the art of the macaron. These delicate almond meringue-based cookies are a challenge to bake but so rewarding. This batch features a variety of pastel colors and vanilla bean ganache.',
        'image' => '/assets/images/macarons.png'
    ],
    [
        'title' => 'The Ultimate Gourmet Burger',
        'slug' => 'ultimate-gourmet-burger',
        'content' => 'A juicy hand-pressed beef patty, melted aged cheddar, caramelized onions, and a toasted brioche bun. This is the burger of your dreams. Served with a side of crispy golden fries.',
        'image' => '/assets/images/burger.png'
    ],
    [
        'title' => 'Authentic Margherita Pizza',
        'slug' => 'authentic-margherita-pizza',
        'content' => 'Simplicity at its finest. Fresh mozzarella, vibrant tomato sauce, and hand-torn basil leaves on a thin, charred crust from a wood-fired oven. A true taste of Naples.',
        'image' => '/assets/images/pizza.png'
    ],
    [
        'title' => 'Buttermilk Chocolate Chip Pancakes',
        'slug' => 'buttermilk-chocolate-chip-pancakes',
        'content' => 'A sweet twist on our classic recipe. These pancakes are packed with melty dark chocolate chips. Perfect for kids and adults alike who want a bit of indulgence for breakfast.',
        'image' => '/assets/images/pancakes.png'
    ],
    [
        'title' => 'Spicy Garlic Tomato Pasta',
        'slug' => 'spicy-garlic-tomato-pasta',
        'content' => 'A quick weeknight favorite. This pasta features a bold sauce made from roasted tomatoes, plenty of garlic, and a pinch of chili flakes for that perfect kick.',
        'image' => '/assets/images/carbonara.png'
    ],
    [
        'title' => 'Strawberry Cream Macarons',
        'slug' => 'strawberry-cream-macarons',
        'content' => 'Pink macaron shells filled with a light strawberry buttercream. These are the perfect treats for a high-tea or as a thoughtful homemade gift.',
        'image' => '/assets/images/macarons.png'
    ],
    [
        'title' => 'Truffle Mushroom Swiss Burger',
        'slug' => 'truffle-mushroom-swiss-burger',
        'content' => 'Elevate your burger game. This version features sautéed mushrooms infused with truffle oil and melted Swiss cheese. Earthy, rich, and sophisticated.',
        'image' => '/assets/images/burger.png'
    ],
    [
        'title' => 'Mediterranean Veggie Pizza',
        'slug' => 'mediterranean-veggie-pizza',
        'content' => 'Loaded with olives, sun-dried tomatoes, spinach, and feta cheese. A colorful and healthy alternative to traditional meat-heavy pizzas.',
        'image' => '/assets/images/pizza.png'
    ]
];

$sql = "INSERT INTO posts (user_id, title, slug, content, image, status) VALUES (:user_id, :title, :slug, :content, :image, 'published')";
$stmt = $db->prepare($sql);

foreach ($posts as $post) {
    try {
        $stmt->execute([
            ':user_id' => $adminId,
            ':title' => $post['title'],
            ':slug' => $post['slug'],
            ':content' => $post['content'],
            ':image' => $post['image']
        ]);
        echo "Created post: " . $post['title'] . "\n";
    } catch (PDOException $e) {
        echo "Error creating post " . $post['title'] . ": " . $e->getMessage() . "\n";
    }
}

echo "Seeding complete.\n";
