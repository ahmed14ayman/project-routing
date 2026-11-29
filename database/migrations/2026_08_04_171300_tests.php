<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // protected $connection = 'pgsql';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tests',function(Blueprint $table){
            //! id
            $table->id();
            // $table->bigIncrements('id2'); // auto increment, alias for id()

            //! numbers
            $table->bigInteger('likes');
            $table->decimal('amount1', $precision = 8, $scale = 2); // 12345678.67 for financial operations 
            $table->float('amount2'); // for scientist 123456.78

            //! text 
            $table->string('name',100); 
            $table->text('description');
            $table->longText('description2');

            //! helpers
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at timestamp column
            $table->morphs('taggable'); // taggable_id and taggable_type columns will be created

            //! indexes 
            $table->fullText('description'); // not working for sqlite
            $table->string('email')->unique();
            $table->index('name');
            $table->index(['email','name']); // composite
            // $table->primary('id');

            //! foreign
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // $table->foreignId('user_id');

            // ->ondelete('cascade') // e.g. if we delete a post , all of the comments will also be deleted
            //->ondelete('set null') // deletes should set the foreign key value to null 
            // ->ondelete('restrict') // if we try to delete a parent record that has child records, the deletion will be restricted and an error will be thrown
            // ->onupdate('cascade') // if we change parent id then in table it also changes automatically
            $table->boolean('confirmed')->default(false);
            $table->dateTime('created_at2', $precision = 0); // $precision = 3 2025-01-01 14:11:23.123
            $table->enum('difficaluty', ['easy', 'medium', 'hard'])->default('easy');

            //! json type column
            $table->json('metadata')->nullable(); //requires `protected $casts = ['metadata' => 'array'];` in model 

            //! modifiers:
            $table->string('email2')->nullable()->default('default@email.com');
            $table->integer('num')->unsigned();
           // $table->integer('num2')->autoIncrement();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
