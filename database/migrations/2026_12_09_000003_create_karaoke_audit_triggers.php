<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $version = DB::selectOne('SELECT VERSION() as v')->v ?? '';
        if (stripos($version, 'TiDB') !== false) {
            // TiDB Cloud does not support SQL CREATE TRIGGER; Eloquent model hooks handle audit logging.
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_audit_harga_menu');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_cegah_harga_negatif');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_audit_total_reservasi');

        DB::unprepared("
            CREATE TRIGGER trg_audit_harga_menu
            AFTER UPDATE ON products
            FOR EACH ROW
            BEGIN
                IF OLD.selling_price <> NEW.selling_price THEN
                    IF NEW.selling_price < OLD.selling_price THEN
                        INSERT INTO db_audit_logs (table_name, record_id, event_type, risk_level, reason, old_price, new_price, created_at)
                        VALUES (
                            'products',
                            NEW.id,
                            'UPDATE',
                            'CRITICAL',
                            CONCAT('Peringatan Potensi Rugi: Harga \"', NEW.name, '\" diturunkan dari Rp ', FORMAT(OLD.selling_price, 0), ' menjadi Rp ', FORMAT(NEW.selling_price, 0)),
                            OLD.selling_price,
                            NEW.selling_price,
                            NOW()
                        );
                    ELSE
                        INSERT INTO db_audit_logs (table_name, record_id, event_type, risk_level, reason, old_price, new_price, created_at)
                        VALUES (
                            'products',
                            NEW.id,
                            'UPDATE',
                            'WARNING',
                            CONCAT('Perubahan Harga Normal: Harga \"', NEW.name, '\" dinaikkan dari Rp ', FORMAT(OLD.selling_price, 0), ' menjadi Rp ', FORMAT(NEW.selling_price, 0)),
                            OLD.selling_price,
                            NEW.selling_price,
                            NOW()
                        );
                    END IF;
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_cegah_harga_negatif
            BEFORE UPDATE ON products
            FOR EACH ROW
            BEGIN
                IF NEW.selling_price < 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'DATABASE ERROR: Harga item tidak boleh bernilai negatif!';
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_audit_total_reservasi
            AFTER UPDATE ON bookings
            FOR EACH ROW
            BEGIN
                IF OLD.total_estimated_price <> NEW.total_estimated_price THEN
                    INSERT INTO db_audit_logs (table_name, record_id, event_type, risk_level, reason, old_price, new_price, created_at)
                    VALUES (
                        'bookings',
                        NEW.id,
                        'UPDATE',
                        IF(NEW.total_estimated_price < OLD.total_estimated_price, 'CRITICAL', 'WARNING'),
                        CONCAT('Perubahan Total Reservasi (', NEW.booking_code, '): berubah dari Rp ', FORMAT(OLD.total_estimated_price, 0), ' menjadi Rp ', FORMAT(NEW.total_estimated_price, 0)),
                        OLD.total_estimated_price,
                        NEW.total_estimated_price,
                        NOW()
                    );
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $version = DB::selectOne('SELECT VERSION() as v')->v ?? '';
        if (stripos($version, 'TiDB') !== false) {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_audit_harga_menu');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_cegah_harga_negatif');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_audit_total_reservasi');
    }
};
