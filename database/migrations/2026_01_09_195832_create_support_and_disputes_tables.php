<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabla de Soporte General (Tickets)
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('subject');
            $table->text('message');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed'])->default('open');
            $table->foreignId('assigned_to')->nullable()->constrained('users'); // Empleado que atiende
            $table->string('user_ip')->nullable();
            $table->timestamps();
        });

        // 2. Tabla de Disputas (Mediación de Órdenes)
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('complainant_id')->constrained('users'); // Quien reporta
            $table->string('reason'); // Motivo seleccionado
            $table->text('description'); // Explicación detallada
            $table->json('evidence_files')->nullable(); // Rutas de fotos/videos
            
            // ESTADO DE LA DISPUTA
            $table->enum('status', [
                'pending',       // Recién creada, vendedor no sabe aún
                'investigating', // Admin en modo "espía"
                'mediating',     // Chat de 3 abierto
                'resolved',      // Cerrada con veredicto
                'escalated'      // Enviada a autoridades
            ])->default('pending');

            // DATOS FORENSES (Caja Negra)
            $table->json('snapshot_data')->nullable(); // Copia de datos de User y Store en ese momento
            $table->string('reporter_ip')->nullable();
            $table->string('reporter_user_agent')->nullable();
            
            $table->foreignId('moderator_id')->nullable()->constrained('users'); // Admin/Empleado a cargo
            $table->text('admin_notes')->nullable(); // Notas privadas internas
            $table->text('verdict')->nullable(); // Resolución final oficial
            $table->timestamps();
        });

        // 3. Mensajes de Soporte y Disputas (Historial de conversación)
        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('messageable_id');
            $table->string('messageable_type'); // SupportTicket o Dispute
            $table->foreignId('user_id')->constrained();
            $table->text('message');
            $table->boolean('is_internal')->default(false); // Para notas entre admins que el usuario no ve
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_messages');
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('support_tickets');
    }
};