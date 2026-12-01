<?php
require_once __DIR__.'/includes/auth.php';
$exists=(int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if(!$exists){
 $pdo->beginTransaction();
 try{
 $s=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin'),(?,?,?,'member')");
 $s->execute(['KapitBayan Administrator','admin@kapitbayan.local',password_hash('Admin@KB2026!',PASSWORD_DEFAULT),'Demo Community Member','member@kapitbayan.local',password_hash('Member@KB2026!',PASSWORD_DEFAULT)]);
 $pdo->exec("INSERT INTO categories(name,description) VALUES ('Infrastructure','Roads, drainage, streetlights and facilities'),('Cleanliness and Sanitation','Waste and sanitation'),('Public Safety','Safety and hazards'),('Community Services','Local services'),('Environment','Environmental concerns'),('Community Activities','Programs and engagement'),('Other Concerns','Other matters')");
 $pdo->exec("INSERT INTO announcements(title,body,published,created_by) VALUES ('Welcome to KapitBayan','We are building a more responsive community together. Share concerns, ideas, and feedback through this portal.',1,1),('Monthly Community Consultation','Residents are invited to share priorities for the next community improvement plan.',1,1)");
 $pdo->exec("INSERT INTO events(title,description,event_date,location,capacity,status,created_by) VALUES ('Community Clean-up Day','Join neighbors for a coordinated clean-up and waste segregation activity.',DATE_ADD(NOW(),INTERVAL 14 DAY),'Community covered court',80,'Upcoming',1),('Open Community Forum','A listening session with local administrators.',DATE_ADD(NOW(),INTERVAL 21 DAY),'Barangay multipurpose hall',100,'Upcoming',1)");
 $pdo->commit(); echo 'Installation complete. Demo accounts created. Delete install.php now for security.';
 }catch(Throwable $e){$pdo->rollBack();throw $e;}
}else echo 'Users already exist. Installer did not modify data. Delete install.php.';
