<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class facility extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `facility` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `branch_id` INT NOT NULL DEFAULT 0,
         `name` VARCHAR(155) NOT NULL,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `facility` (`branch_id`, `name`) VALUES
         (0, 'Test1 Tesis'),
         (0, 'Test2 Tesis')");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `facility`");
   }
}
