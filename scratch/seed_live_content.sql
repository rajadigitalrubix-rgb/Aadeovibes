TRUNCATE TABLE hero_sliders;

INSERT INTO hero_sliders (title, subtitle, image_path, button_link, button_text, sort_order) VALUES
('Summer Collection 2026', 'Embrace the sunshine with our vibrant new arrivals.', '/assets/img/hero-collection.jpg', '/category/women-tops', 'Shop Collection', 1),
('Elegant Ethnic Wear', 'Discover the beauty of traditional craftsmanship.', '/assets/img/category-ethnic.jpg', '/category/women-ethnic', 'Explore Now', 2),
('Minimalist Essentials', 'Build your perfect capsule wardrobe today.', '/assets/img/hero-fashion-banner.jpg', '/category/women-tops', 'Shop Essentials', 3),
('Evening Glamour', 'Turn heads with our exclusive evening dresses.', '/assets/img/category-dresses.jpg', '/category/women-dresses', 'View Dresses', 4),
('Men''s Collection', 'Upgrade your everyday style with our new menswear.', '/assets/img/category-men.jpg', '/category/men', 'Shop Men''s', 5);

INSERT INTO settings (`key`, `value`) VALUES 
('home_current_offers_title', 'Current Offers'),
('home_current_offers_desc', 'Enjoy up to 50% off on selected items this week. Do not miss out on our biggest clearance sale of the year.'),
('home_current_offers_btn_text', 'Shop the Sale'),
('home_current_offers_btn_link', '/shop?sale=1'),
('home_mission_text', 'Our mission is to empower individuals through fashion. We believe that everyone deserves to look and feel their best, which is why we curate high-quality, sustainable clothing that fits every body and every budget.'),
('home_vision_text', 'We envision a world where fashion is accessible, inclusive, and environmentally conscious. By partnering with ethical manufacturers, we are building a brand that you can wear with pride.'),
('home_mission_image', '/assets/img/hero-fashion-banner.jpg'),
('home_testimonials', '[{"quote":"The quality is absolutely stunning. I ordered 3 dresses and each one exceeded my expectations. Will definitely shop again!","name":"Priya Sharma","location":"Mumbai, India","rating":5},{"quote":"Fast delivery, beautiful packaging, and the fabric is so comfortable. Aadeo Vibes has become my go-to fashion store.","name":"Rahul Verma","location":"Delhi, India","rating":5},{"quote":"Ordered a kurta set for a wedding and received SO many compliments. The fit guide was accurate and returns were easy.","name":"Ananya Patel","location":"Bangalore, India","rating":5}]')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
