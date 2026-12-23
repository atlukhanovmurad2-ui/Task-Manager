START TRANSACTION;
INSERT INTO tags (name) VALUES ('Programming'),('PHP'),('Research'),('Exam'),('Errands'),('Quick task'),('Writing');
SET @programming = (SELECT id FROM tags WHERE name = 'Programming');
SET @php = (SELECT id FROM tags WHERE name = 'PHP');
SET @research = (SELECT id FROM tags WHERE name = 'Research');
SET @exam = (SELECT id FROM tags WHERE name = 'Exam');
SET @errands = (SELECT id FROM tags WHERE name = 'Errands');
SET @quick = (SELECT id FROM tags WHERE name = 'Quick task');
SET @writing = (SELECT id FROM tags WHERE name = 'Writing');

INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Math homework','Complete the remaining practice problems.',1,5,2,3,3,CURRENT_DATE + INTERVAL 2 DAY);
SET @a = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Database design','Review foreign keys and the junction table.',1,4,1,3,4,CURRENT_DATE + INTERVAL 3 DAY);
SET @b = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Fix API endpoint','Validate incoming parameters and improve error handling.',2,4,2,4,3,CURRENT_DATE - INTERVAL 1 DAY);
SET @c = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Project report','Summarize results and technical choices.',1,3,3,3,4,CURRENT_DATE - INTERVAL 2 DAY);
SET @d = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Buy groceries','Milk, rice, fruit.',3,3,1,1,2,CURRENT_DATE);
SET @e = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Read documentation','Review PDO prepared statements.',1,2,1,2,3,NULL);
SET @f = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Clean desk',NULL,4,2,3,1,1,CURRENT_DATE - INTERVAL 3 DAY);
SET @g = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Draft presentation',NULL,1,3,4,2,3,CURRENT_DATE + INTERVAL 4 DAY);
SET @h = LAST_INSERT_ID();
INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
VALUES ('Plan next week',NULL,5,1,1,NULL,NULL,NULL);

INSERT INTO task_tags (task_id,tag_id) VALUES
(@a,@exam),(@b,@programming),(@b,@php),(@c,@programming),(@c,@php),
(@d,@research),(@d,@writing),(@e,@errands),(@e,@quick),
(@f,@programming),(@f,@php),(@g,@quick),(@h,@writing);
COMMIT;
