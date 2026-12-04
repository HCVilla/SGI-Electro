<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261126000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crea la tabla trabajos_preventivos para los avisos únicos por cliente y área.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE trabajos_preventivos (
                id INT AUTO_INCREMENT NOT NULL,
                cliente_id INT NOT NULL,
                subdivision_id INT DEFAULT NULL,
                fecha DATE NOT NULL,
                descripcion LONGTEXT NOT NULL,
                meses INT NOT NULL,
                proximo_aviso DATE NOT NULL,
                ultimo_realizado DATE DEFAULT NULL,
                activo TINYINT(1) NOT NULL DEFAULT 1,
                creado DATETIME DEFAULT NULL,
                INDEX idx_trabajos_preventivos_cliente (cliente_id),
                INDEX idx_trabajos_preventivos_subdivision (subdivision_id),
                INDEX idx_trabajos_preventivos_proximo_aviso (proximo_aviso),
                PRIMARY KEY (id),
                CONSTRAINT fk_trabajos_preventivos_cliente FOREIGN KEY (cliente_id) REFERENCES clientes (id) ON DELETE CASCADE,
                CONSTRAINT fk_trabajos_preventivos_subdivision FOREIGN KEY (subdivision_id) REFERENCES subdivisiones_cliente (id) ON DELETE SET NULL
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
            SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE trabajos_preventivos');
    }
}
