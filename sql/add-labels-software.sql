-- Run once, as MySQL root, on a database that already has the CV backup columns.
-- Fresh databases use sql/schema.sql and do not need this file.
--
--   mysql -u root -p pt_inventory < sql/add-labels-software.sql

SET NAMES utf8mb4;

ALTER TABLE lookups
  MODIFY kind ENUM('client', 'environment', 'application', 'os', 'zone', 'label') NOT NULL;

CREATE TABLE IF NOT EXISTS db_vm_applications (
  db_vm_id INT UNSIGNED NOT NULL,
  application_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (db_vm_id, application_id),
  KEY idx_dva_application (application_id),
  CONSTRAINT fk_dva_vm FOREIGN KEY (db_vm_id) REFERENCES db_vms (id) ON DELETE CASCADE,
  CONSTRAINT fk_dva_application FOREIGN KEY (application_id) REFERENCES lookups (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS app_vm_labels (
  app_vm_id INT UNSIGNED NOT NULL,
  label_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (app_vm_id, label_id),
  KEY idx_avl_label (label_id),
  CONSTRAINT fk_avl_vm FOREIGN KEY (app_vm_id) REFERENCES app_vms (id) ON DELETE CASCADE,
  CONSTRAINT fk_avl_label FOREIGN KEY (label_id) REFERENCES lookups (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS db_vm_labels (
  db_vm_id INT UNSIGNED NOT NULL,
  label_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (db_vm_id, label_id),
  KEY idx_dvl_label (label_id),
  CONSTRAINT fk_dvl_vm FOREIGN KEY (db_vm_id) REFERENCES db_vms (id) ON DELETE CASCADE,
  CONSTRAINT fk_dvl_label FOREIGN KEY (label_id) REFERENCES lookups (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO lookups (kind, name, active, sort_order)
SELECT 'label', 'CV Backup', 1, 10
WHERE EXISTS (
  SELECT 1 FROM app_vms WHERE cv_backup = 1
  UNION
  SELECT 1 FROM db_vms WHERE cv_backup = 1
)
AND NOT EXISTS (
  SELECT 1 FROM lookups WHERE kind = 'label' AND name = 'CV Backup'
);

INSERT IGNORE INTO app_vm_labels (app_vm_id, label_id)
SELECT v.id, l.id
FROM app_vms v
JOIN lookups l ON l.kind = 'label' AND l.name = 'CV Backup'
WHERE v.cv_backup = 1;

INSERT IGNORE INTO db_vm_labels (db_vm_id, label_id)
SELECT v.id, l.id
FROM db_vms v
JOIN lookups l ON l.kind = 'label' AND l.name = 'CV Backup'
WHERE v.cv_backup = 1;

ALTER TABLE app_vms DROP CHECK chk_app_cv_backup;
ALTER TABLE app_vms DROP COLUMN cv_backup;
ALTER TABLE db_vms DROP CHECK chk_db_cv_backup;
ALTER TABLE db_vms DROP COLUMN cv_backup;
