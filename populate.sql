-- 1️⃣ IMAGES
INSERT INTO image (file_path, uploader_id, alt_text)
VALUES
 ('/img/default_profile.png', NULL, 'Default profile image'),
 ('/img/banner_default.png', NULL, 'Default banner'),
 ('/uploads/user1.png', NULL, 'User 1 profile'),
 ('/uploads/user2.png', NULL, 'User 2 profile');

-- 2️⃣ USERS
INSERT INTO users (name, username, email, password, location, is_google_auth, bio, profile_image_id, profile_banner_id)
VALUES
 ('Alice Johnson', 'alice', 'alice@example.com', 'hashed_pw1', 'USA', FALSE, 'Tech writer', 3, 2),
 ('Bob Smith', 'bob_s', 'bob@example.com', 'hashed_pw2', 'UK', TRUE, 'Photographer & blogger', 4, 2),
 ('Charlie Ray', 'charlie', 'charlie@example.com', 'hashed_pw3', 'Canada', FALSE, 'Science enthusiast', 1, 2);

-- Update uploader_id now that user IDs exist
UPDATE image SET uploader_id = 1 WHERE id = 3;
UPDATE image SET uploader_id = 2 WHERE id = 4;

-- 3️⃣ FOLLOW RELATIONSHIPS
INSERT INTO user_follow (follower_id, followed_id)
VALUES
 (1, 2),
 (2, 1),
 (3, 1);

-- 4️⃣ ARTICLES
INSERT INTO article (author_id, title, subtitle, summary, content, cover_img_id, read_time, status, view_count, publish_date)
VALUES
 (1, 'Introduction to AI', 'How AI is changing the world', 'A beginner overview of AI', 'Full content here...', 3, 5, 'published', 120, NOW()),
 (2, 'Photography 101', NULL, 'Basics of photography', 'Camera settings and more...', 4, 7, 'published', 80, NOW()),
 (3, 'Space Exploration', 'The future of humanity', 'Why space matters', 'We go beyond...', NULL, 6, 'draft', 0, NULL);

-- 5️⃣ TRUST ANALYSIS
INSERT INTO trust_analysis (article_id, score, description)
VALUES
 (1, 85, 'Verified references and high credibility'),
 (2, 72, 'User submitted, partial verification');

-- 6️⃣ COMMENTS
INSERT INTO comment (user_id, article_id, content)
VALUES
 (2, 1, 'Great article!'),
 (3, 1, 'Very informative, thanks!'),
 (1, 2, 'Nice tips!');

-- 7️⃣ TAGS
INSERT INTO tag (name, description, created_by, requires_trust_score)
VALUES
 ('Technology', 'All tech related content', 1, FALSE),
 ('Photography', 'Images, cameras, editing', 2, FALSE),
 ('Science', 'Scientific knowledge and discoveries', 3, TRUE);

-- 8️⃣ ARTICLE → TAG RELATION
INSERT INTO article_tag (tag_id, article_id)
VALUES
 (1, 1),
 (2, 2),
 (3, 3),
 (1, 3);

-- 9️⃣ TAG CLAIMED BY USERS
INSERT INTO tag_user (tag_id, user_id)
VALUES
 (1, 1),
 (2, 2),
 (3, 3);

-- 🔟 TOPIC PROPOSALS
INSERT INTO topic_proposal (user_id, title, description, status, requires_trust_score)
VALUES
 (3, 'Quantum Computing', 'Deep dive into QC', 'pending', TRUE),
 (1, 'Drone Photography', 'Art of drone capturing', 'approved', FALSE);

-- 1️⃣1️⃣ ARTICLES REACTIONS
INSERT INTO reaction (user_id, article_id, type)
VALUES
 (2, 1, 'upvote'),
 (3, 1, 'favorite'),
 (1, 2, 'favorite');

-- 1️⃣2️⃣ NOTIFICATIONS
INSERT INTO notification (user_id, title, message, type)
VALUES
 (1, 'New Comment', 'Bob commented on your article', 'comment'),
 (2, 'You got a follower!', 'Alice is now following you', 'follow');

-- 1️⃣3️⃣ REPORTS
INSERT INTO report (user_id, summary)
VALUES
 (2, 'Inaccurate info detected'),
 (3, 'Suspicious comment in article 1');