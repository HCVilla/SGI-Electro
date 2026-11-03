<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20190530151844 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'mysql', 'Migration can only be executed safely on \'mysql\'.');

        $this->addSql('CREATE TABLE gastos (id INT AUTO_INCREMENT NOT NULL, usuario_id INT DEFAULT NULL, cliente_id INT DEFAULT NULL, subdivision_id INT DEFAULT NULL, detalle TEXT DEFAULT NULL, monto DOUBLE PRECISION DEFAULT NULL, fecha_gasto DATETIME DEFAULT NULL, creado DATETIME DEFAULT NULL, tipo VARCHAR(100) DEFAULT NULL, INDEX fk_gastos_usuario (usuario_id), INDEX fk_gastos_cliente (cliente_id), INDEX fk_gastos_subdivision_cliente (subdivision_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
        $this->addSql('CREATE TABLE resumen (id INT AUTO_INCREMENT NOT NULL, cliente_id INT DEFAULT NULL, detalle TEXT DEFAULT NULL, nro_resumen INT DEFAULT NULL, fecha_resumen DATETIME DEFAULT NULL, creado DATETIME DEFAULT NULL, INDEX fk_resumen_cliente (cliente_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
        $this->addSql('ALTER TABLE gastos ADD CONSTRAINT FK_17A58ACDB38439E FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE gastos ADD CONSTRAINT FK_17A58ACDE734E51 FOREIGN KEY (cliente_id) REFERENCES clientes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE gastos ADD CONSTRAINT FK_17A58ACE05F13C FOREIGN KEY (subdivision_id) REFERENCES subdivisiones_cliente (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE resumen ADD CONSTRAINT FK_AEBEC1EADE734E51 FOREIGN KEY (cliente_id) REFERENCES clientes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE clientes DROP FOREIGN KEY fk_clientes_usuario');
        $this->addSql('ALTER TABLE clientes ADD CONSTRAINT FK_50FE07D7DB38439E FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'mysql', 'Migration can only be executed safely on \'mysql\'.');

        $this->addSql('DROP TABLE gastos');
        $this->addSql('DROP TABLE resumen');
        $this->addSql('ALTER TABLE clientes DROP FOREIGN KEY FK_50FE07D7DB38439E');
        $this->addSql('ALTER TABLE clientes ADD CONSTRAINT fk_clientes_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)');
    }
}
