-- Pilih database habitwell_admin sebelum menjalankan query ini.
-- Jalankan tiap bagian untuk melihat tabel dan kolom pada fitur terkait.

-- Backoffice
SHOW TABLES LIKE 'admins';
DESCRIBE admins;
SHOW TABLES LIKE 'categories';
DESCRIBE categories;
SHOW TABLES LIKE 'habits';
DESCRIBE habits;
SHOW TABLES LIKE 'achievements';
DESCRIBE achievements;
SHOW TABLES LIKE 'user_achievements';
DESCRIBE user_achievements;
SHOW TABLES LIKE 'contents';
DESCRIBE contents;

-- Akun dan pengaturan pengguna
SHOW TABLES LIKE 'users';
DESCRIBE users;
SHOW TABLES LIKE 'user_settings';
DESCRIBE user_settings;
SHOW TABLES LIKE 'user_history';
DESCRIBE user_history;

-- Kebiasaan dan jadwal
SHOW TABLES LIKE 'habit_schedules';
DESCRIBE habit_schedules;
SHOW TABLES LIKE 'habit_reminders';
DESCRIBE habit_reminders;
SHOW TABLES LIKE 'habit_logs';
DESCRIBE habit_logs;
SHOW TABLES LIKE 'v_habit_daily_summary';
DESCRIBE v_habit_daily_summary;

-- Aktivitas wellness
SHOW TABLES LIKE 'wellness_activities';
DESCRIBE wellness_activities;
SHOW TABLES LIKE 'wellness_steps';
DESCRIBE wellness_steps;
SHOW TABLES LIKE 'activity_sessions';
DESCRIBE activity_sessions;

-- Paket premium, langganan, dan pembayaran
SHOW TABLES LIKE 'subscription_plans';
DESCRIBE subscription_plans;
SHOW TABLES LIKE 'subscriptions';
DESCRIBE subscriptions;
SHOW TABLES LIKE 'payment_transactions';
DESCRIBE payment_transactions;
SHOW TABLES LIKE 'v_payment_history';
DESCRIBE v_payment_history;
