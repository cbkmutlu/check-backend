<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class procedure extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `procedure` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `company_id` INT NOT NULL DEFAULT 0,
         `procedure_id` INT NOT NULL DEFAULT 0,
         `facility_id` INT NOT NULL DEFAULT 0,
         `unit` VARCHAR(255) NOT NULL,
         `no` VARCHAR(55) NULL DEFAULT NULL,
         `reference` VARCHAR(155) NOT NULL,
         `status` BOOLEAN NOT NULL DEFAULT 1,
         `notes` VARCHAR(1000) NULL DEFAULT NULL,
         `steps` VARCHAR(1000) NULL DEFAULT NULL,
         `removes` VARCHAR(1000) NULL DEFAULT NULL,
         `version` INT NOT NULL DEFAULT 0,
         `revised_at` TIMESTAMP NULL DEFAULT NULL,
         `revised_by` INT NOT NULL DEFAULT 0,
         `prepared_at` TIMESTAMP(3) NULL DEFAULT NULL,
         `prepared_by` INT NOT NULL DEFAULT 0,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `procedure`
         (`company_id`, `procedure_id`, `facility_id`, `unit`, `no`, `reference`, `status`, `notes`, `steps`, `removes`, `version`, `revised_at`, `revised_by`, `prepared_at`, `prepared_by`) VALUES (
            1,
            0,
            1,
            'Unite',
            '1',
            'Referans',
            1,
            'YAPILACAK OLAN BAKIM/ONARIM/TEMİZLİK ÇALIŞMALARINDA UYGULANACAK OLAN EKED ÇALIŞMASI TALİMATI',
            '1-Belirtilen KKD\'leri kullanmadan çalışmaya başlamayın. 2-Alanı kontrol edin ve etkilenecek tüm personeli bilgilendirin. 3-Makineyi uygun bir şekilde kapatın. 4-Tüm enerji kaynaklarını kesin. 5-EKED aparatlarını, kilitlerini, etiketlerini takın ve uygulayın. 6-Makine ve ekipmanda muhafaza edilen artık veya kalıntı enerjiyi boşaltın. 7-Tüm enerji noktalarının enerjisinin tamamen kesildiğini doğrulayın.',
            '1-Tüm araç ve ekipmanların kaldırıldığından emin olun. 2-Tüm çalışanların güvenli bir konumda olduklarını doğrulayın. 3-Enerji noktalarının kapalı (off) pozisyonunda olduklarını doğrulayın. 4-Kilitleme cihazlarını kaldırın ve makineye yeniden enerji verin. 5-Etkilenen çalışanlara bakımın tamamlandığını bildirin.',
            1,
            NULL,
            0,
            '2025-10-13 12:00:00',
            3
         )");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `procedure`");
   }
}
