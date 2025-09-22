<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingFeatures extends Migration
{
    public function up()
    {
        // Ajout des colonnes manquantes à la table rooms
        Schema::table('rooms', function (Blueprint $table) {
            // Informations complémentaires sur la chambre
            $table->integer('max_occupancy')->default(2)->after('price');
            $table->integer('size_sqm')->nullable()->after('max_occupancy');
            $table->string('view_type')->nullable()->after('size_sqm');
            $table->boolean('is_smoking_allowed')->default(false)->after('view_type');
            $table->json('amenities')->nullable()->after('is_smoking_allowed');
            $table->boolean('is_breakfast_included')->default(false)->after('amenities');
            $table->boolean('is_refundable')->default(true)->after('is_breakfast_included');
            $table->decimal('cancellation_fee', 10, 2)->default(0)->after('is_refundable');
            $table->integer('cancellation_days')->default(1)->after('cancellation_fee');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('cancellation_days');
        });

        // Table des équipements de l'hôtel
        if (!Schema::hasTable('hotel_amenities')) {
            Schema::create('hotel_amenities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('icon')->nullable();
                $table->timestamps();
            });
        }

        // Table de liaison entre les chambres et les équipements
        if (!Schema::hasTable('room_amenities')) {
            Schema::create('room_amenities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->onDelete('cascade');
                $table->foreignId('hotel_amenity_id')->constrained('hotel_amenities')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // Table des types de lit
        if (!Schema::hasTable('bed_types')) {
            Schema::create('bed_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        // Table de liaison entre les chambres et les types de lit
        if (!Schema::hasTable('room_bed_types')) {
            Schema::create('room_bed_types', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->onDelete('cascade');
                $table->foreignId('bed_type_id')->constrained('bed_types')->onDelete('cascade');
                $table->integer('quantity')->default(1);
                $table->timestamps();
            });
        }

        // Table des photos des chambres
        if (!Schema::hasTable('room_photos')) {
            Schema::create('room_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->onDelete('cascade');
                $table->string('image_path');
                $table->boolean('is_primary')->default(false);
                $table->integer('display_order')->default(0);
                $table->timestamps();
            });
        }

        // Table des avis et notations
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
                $table->string('guest_name');
                $table->string('guest_email');
                $table->integer('rating');
                $table->text('comment');
                $table->boolean('is_approved')->default(false);
                $table->timestamps();
            });
        }

        // Table des types de chambres
        if (!Schema::hasTable('room_types')) {
            Schema::create('room_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('icon')->nullable();
                $table->timestamps();
            });
        }

        // Ajout de la clé étrangère pour le type de chambre
        if (!Schema::hasColumn('rooms', 'room_type_id')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->foreignId('room_type_id')->nullable()->constrained('room_types')->onDelete('set null')->after('id');
            });
        }
    }

    public function down()
    {
        // Suppression des tables ajoutées
        Schema::dropIfExists('room_photos');
        Schema::dropIfExists('room_bed_types');
        Schema::dropIfExists('room_amenities');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('bed_types');
        
        // Suppression des colonnes ajoutées
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn([
                'max_occupancy',
                'size_sqm',
                'view_type',
                'is_smoking_allowed',
                'amenities',
                'is_breakfast_included',
                'is_refundable',
                'cancellation_fee',
                'cancellation_days',
                'tax_rate'
            ]);
            
            if (Schema::hasColumn('rooms', 'room_type_id')) {
                $table->dropForeign(['room_type_id']);
                $table->dropColumn('room_type_id');
            }
        });
        
        Schema::dropIfExists('room_types');
        Schema::dropIfExists('hotel_amenities');
    }
}
