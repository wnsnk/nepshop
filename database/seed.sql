USE webshopDB;
-- password for all example users: Admin123!

INSERT INTO `users` (`id`, `email_address`, `password_hash`, `postal_code`, `house_number`, `street_name`, `city`, `is_admin`) VALUES
(21, 'admin', '$2y$12$cZYQOjsVAmFD4nDDcXfz.OS27lXrHgiMhklBnJMGNCVbhNbn9RO12', '1234AB', '1', 'Maanhof', 'Oude-Tonge', 1),
(22, 'hans@example.com', '$2y$12$cZYQOjsVAmFD4nDDcXfz.OS27lXrHgiMhklBnJMGNCVbhNbn9RO12', '1234AB', '2', 'Maanhof', 'Oude-Tonge', 0),
(23, 'charlie@example.com', '$2y$12$cZYQOjsVAmFD4nDDcXfz.OS27lXrHgiMhklBnJMGNCVbhNbn9RO12', '1234AB', '3', 'Maanhof', 'Oude-Tonge', 0);


INSERT INTO `products` (`id`, `product_name`, `product_description`, `img_url`, `size_amount`, `product_price`) VALUES
(335, 'T-Shirt met opdruk', 'Beige T-Shirt met blauwe opdruk.', 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 60, \"xs\": 24, \"s\": 12, \"m\": 23, \"l\": 26, \"xl\": 38, \"xxl\": 37}', 40.00),
(336, 'Oranje trui', 'Stijlvolle oranje trui gemaakt van polyester.', 'https://images.unsplash.com/photo-1578587018452-892bacefd3f2?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 22, \"xs\": 11, \"s\": 50, \"m\": 50, \"l\": 12, \"xl\": 40, \"xxl\": 56}', 29.99),
(337, 'Outcast T-shirt', 'Wit T-Shirt met opdruk van Outcast.', 'https://images.unsplash.com/photo-1527719327859-c6ce80353573?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 29, \"xs\": 59, \"s\": 50, \"m\": 41, \"l\": 50, \"xl\": 13, \"xxl\": 17}', 19.99),
(338, 'Trui 705', 'Zwarte trui met opdruk van 705.', 'https://images.unsplash.com/photo-1618354691321-e851c56960d1?q=80&w=715&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 44, \"xs\": 36, \"s\": 29, \"m\": 49, \"l\": 40, \"xl\": 48, \"xxl\": 74}', 34.99),
(339, 'T-Shirt Leave the road', 'Wit T-shirt met opdruk.', 'https://images.unsplash.com/photo-1554568218-0f1715e72254?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 16, \"xs\": 30, \"s\": 28, \"m\": 21, \"l\": 10, \"xl\": 55, \"xxl\": 19}', 12.99),
(340, 'Oranje winterjas', 'Zwart/Oranje winterjas.', 'https://images.unsplash.com/photo-1613422448762-c13f05ae758a?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 16, \"xs\": 30, \"s\": 28, \"m\": 21, \"l\": 10, \"xl\": 55, \"xxl\": 19}', 69.99),
(341, 'Bruine wollen trui', 'Handgemaakte wollen trui', 'https://images.unsplash.com/photo-1773747310662-e7cc9e681226?q=80&w=722&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 30, \"xs\": 46, \"s\": 39, \"m\": 67, \"l\": 18, \"xl\": 42, \"xxl\": 16}', 45.00),
(342, 'Leren jas', 'Leren jas', 'https://images.unsplash.com/photo-1727515546577-f7d82a47b51d?q=80&w=736&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '{\"xxs\": 25, \"xs\": 58, \"s\": 42, \"m\": 42, \"l\": 74, \"xl\": 55, \"xxl\": 36}', 89.99);


INSERT INTO `orders` (`id`, `customer_id`, `items`, `total_amount`, `shipping_costs`, `payment_method`, `status`, `date_time`) VALUES
(19, 22, '[{\"id\":339,\"productName\":\"T-Shirt Leave the road\",\"description\":\"Wit T-shirt met opdruk.\",\"size\":\"l\",\"amount\":1,\"price\":12.99},{\"id\":337,\"productName\":\"Outcast T-shirt\",\"description\":\"Wit T-Shirt met opdruk van Outcast.\",\"size\":\"l\",\"amount\":1,\"price\":19.99}]', 32.98, 4.99, 'Mydeal', 'ORDER CREATED', '2026-12-22 11:17:44'),
(20, 23, '[{\"id\":338,\"productName\":\"Trui 705\",\"description\":\"Zwarte trui met opdruk van 705.\",\"size\":\"m\",\"amount\":1,\"price\":34.99},{\"id\":342,\"productName\":\"Leren jas\",\"description\":\"Leren jas\",\"size\":\"s\",\"amount\":1,\"price\":89.99},{\"id\":335,\"productName\":\"T-Shirt met opdruk\",\"description\":\"Beige T-Shirt met blauwe opdruk.\",\"size\":\"s\",\"amount\":1,\"price\":40},{\"id\":335,\"productName\":\"T-Shirt met opdruk\",\"description\":\"Beige T-Shirt met blauwe opdruk.\",\"size\":\"m\",\"amount\":1,\"price\":40}]', 204.98, 0.00, 'Klorno', 'ORDER CREATED', '2026-12-22 11:19:02');
COMMIT;
