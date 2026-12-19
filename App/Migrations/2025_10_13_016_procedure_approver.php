<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class procedure_approver extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `procedure_approver` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `procedure_id` INT NOT NULL DEFAULT 0,
         `employee_id` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `procedure_approver` (`procedure_id`, `employee_id`) VALUES
         (1, 1),
         (1, 2)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `procedure_approver`");
   }
}
