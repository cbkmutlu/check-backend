<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class company extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `company` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `user_id` INT NOT NULL DEFAULT 0,
         `name` VARCHAR(155) NOT NULL,
         `description` VARCHAR(255) NULL DEFAULT NULL,
         `image` VARCHAR(255) NULL DEFAULT NULL,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `company` (`user_id`, `name`, `description`, `image`) VALUES
         ('1', 'Test Firma', 'Açıklama', 'company/1.jpg')
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `company`");
   }
}
