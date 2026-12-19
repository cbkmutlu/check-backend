<?php

declare(strict_types=1);

namespace App\Modules\Procedure;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class ProcedureRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'procedure'
   ) {
   }

   /**
    * Reference ile kayıt getir
    */
   public function findOneByReference(string $reference): array|false {
      return $this->database
         ->prepare("SELECT * FROM `{$this->table}`
            WHERE `reference` = :reference
               AND deleted_at IS NULL
         ")
         ->execute([
            'reference' => $reference
         ])
         ->fetch();
   }

   /**
    * Tüm kayıtları limit ve offset ile getir
    */
   public function findAllLimit(array $params): array {
      return $this->database
         ->prepare("SELECT p.*
            FROM `{$this->table}` as p
            LEFT JOIN facility ON facility.id = p.facility_id
            WHERE (
               p.unit COLLATE utf8mb4_general_ci LIKE ? OR
               p.reference COLLATE utf8mb4_general_ci LIKE ? OR
               facility.name COLLATE utf8mb4_general_ci LIKE ?
            )
               AND p.deleted_at IS NULL
            ORDER BY {$params['sortBy']} {$params['orderBy']}
            LIMIT {$params['limit']} OFFSET {$params['offset']}
         ")
         ->execute([
            "%{$params['filter']}%",
            "%{$params['filter']}%",
            "%{$params['filter']}%"
         ])
         ->fetchAll();
   }

   /**
    * Tüm kayıtların sayısını getir
    */
   public function findAllCount(?string $filter = null): int {
      return $this->database
         ->prepare("SELECT COUNT(DISTINCT p.id)
            FROM `{$this->table}` as p
            LEFT JOIN facility ON facility.id = p.facility_id
            WHERE (
               p.unit COLLATE utf8mb4_general_ci LIKE ? OR
               p.reference COLLATE utf8mb4_general_ci LIKE ? OR
               facility.name COLLATE utf8mb4_general_ci LIKE ?
            )
               AND p.deleted_at IS NULL
         ")
         ->execute([
            "%{$filter}%",
            "%{$filter}%",
            "%{$filter}%"
         ])
         ->fetch('FETCH_COLUMN', 0);
   }

   /**
    * Id listesi ile image'ları getir
    */
   public function getImagesByIdList(string $idList): array {
      return $this->database
         ->prepare("SELECT pi.image AS `image`, t.image AS `thumb`
            FROM procedure_image pi
            LEFT JOIN procedure_image t ON t.image_id = pi.id
            WHERE pi.id IN ({$idList})
         ")
         ->execute()
         ->fetchAll();
   }

   /**
    * Procedure'a ait image'ları getir
    */
   public function getImagesByProcedure(int $procedure_id): array {
      return $this->database
         ->prepare("SELECT pi.*
            FROM procedure_image pi
            WHERE pi.procedure_id = :procedure_id
               AND pi.image_id = 0
            ORDER BY (pi.order = 0), pi.order ASC
         ")
         ->execute([
            'procedure_id' => $procedure_id
         ])
         ->fetchAll();
   }

   /**
    * Image'a ait thumb'ı getir
    */
   public function getThumbByImageId(int $image_id): array|false {
      return $this->database
         ->prepare("SELECT pi.image
            FROM procedure_image pi
            WHERE pi.image_id = :image_id
               AND pi.order = 0
            LIMIT 1
         ")
         ->execute([
            'image_id' => $image_id
         ])
         ->fetch();
   }

   /**
    * Procedure'a ait pictogram'ları getir
    */
   public function getPictogramsByProcedure(int $procedure_id): array {
      return $this->database
         ->prepare("SELECT p.id, p.name, p.description, p.type, p.image, p.order
            FROM pictogram p
            INNER JOIN procedure_pictogram ip ON p.id = ip.pictogram_id
            WHERE p.deleted_at IS NULL
               AND ip.procedure_id = :procedure_id
         ")
         ->execute([
            'procedure_id' => $procedure_id
         ])
         ->fetchAll();
   }

   /**
    * Procedure'a ait approver'ları getir
    */
   public function getApproversByProcedure(int $procedure_id): array {
      return $this->database
         ->prepare("SELECT e.*
            FROM employee e
            INNER JOIN procedure_approver pa ON e.id = pa.employee_id
            WHERE e.deleted_at IS NULL
               AND pa.procedure_id = :procedure_id
         ")
         ->execute([
            'procedure_id' => $procedure_id
         ])
         ->fetchAll();
   }

   /**
    * Procedure'a ait directive'leri getir
    */
   public function getDirectivesByProcedure(int $procedure_id): array {
      return $this->database
         ->prepare("SELECT p.id, p.source_id, p.no, p.order, p.application_method, p.control_method
            FROM procedure_directive p
            WHERE p.procedure_id = :procedure_id
            ORDER BY (p.order = 0), p.order ASC
         ")
         ->execute([
            'procedure_id' => $procedure_id
         ])
         ->fetchAll();
   }

   /**
    * Directive'e ait responsible'ları getir
    */
   public function getResponsiblesByDirective(int $directive_id): array {
      return $this->database
         ->prepare("SELECT e.id, e.company_id, e.name, e.surname, e.type
            FROM employee e
            INNER JOIN directive_responsible dr ON e.id = dr.employee_id
            WHERE e.deleted_at IS NULL
               AND dr.directive_id = :directive_id
         ")
         ->execute([
            'directive_id' => $directive_id
         ])
         ->fetchAll();
   }

   /**
    * Directive'e ait equipment'ları getir
    */
   public function getEquipmentsByDirective(int $directive_id): array {
      return $this->database
         ->prepare("SELECT eq.id, eq.name, eq.description, eq.image, de.order
            FROM equipment eq
            INNER JOIN directive_equipment de ON eq.id = de.equipment_id
            WHERE eq.deleted_at IS NULL
               AND de.directive_id = :directive_id
            ORDER BY
               (de.order = 0),
               de.order ASC
         ")
         ->execute([
            'directive_id' => $directive_id
         ])
         ->fetchAll();
   }

   /**
    * Image'a ait source'ları getir
    */
   public function getSourcesByImage(int $image_id): array {
      return $this->database
         ->prepare("SELECT im.id, im.text, im.color, im.label_style, im.point_style, im.line_style
            FROM image_source im
            WHERE im.image_id = :image_id
         ")
         ->execute([
            'image_id' => $image_id
         ])
         ->fetchAll();
   }
}
