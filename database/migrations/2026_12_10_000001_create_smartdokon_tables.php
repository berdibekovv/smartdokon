<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name',100)->unique();$t->timestamps();});
  Schema::create('products',function(Blueprint $t){$t->id();$t->foreignId('category_id')->nullable();$t->string('name',150);$t->string('barcode',50)->nullable()->unique();$t->decimal('cost_price',15,2)->default(0);$t->decimal('sell_price',15,2)->default(0);$t->integer('quantity')->default(0);$t->integer('min_quantity')->default(5);$t->timestamps();});
  Schema::create('customers',function(Blueprint $t){$t->id();$t->string('full_name',100);$t->string('phone',30)->nullable();$t->decimal('debt',15,2)->default(0);$t->timestamps();});
  Schema::create('sales',function(Blueprint $t){$t->id();$t->foreignId('user_id');$t->foreignId('customer_id')->nullable();$t->decimal('total',15,2);$t->decimal('total_cost',15,2);$t->decimal('paid_cash',15,2)->default(0);$t->decimal('paid_card',15,2)->default(0);$t->decimal('debt_amount',15,2)->default(0);$t->timestamps();});
  Schema::create('sale_items',function(Blueprint $t){$t->id();$t->foreignId('sale_id');$t->foreignId('product_id');$t->integer('quantity');$t->decimal('cost_price',15,2);$t->decimal('sell_price',15,2);$t->decimal('subtotal',15,2);$t->timestamps();});
  Schema::create('expenses',function(Blueprint $t){$t->id();$t->string('type',20);$t->decimal('amount',15,2);$t->string('note',255)->nullable();$t->date('expense_date');$t->foreignId('user_id')->nullable();$t->timestamps();});
  Schema::create('stock_history',function(Blueprint $t){$t->id();$t->foreignId('product_id');$t->string('type',20);$t->integer('quantity');$t->string('note',255)->nullable();$t->foreignId('user_id')->nullable();$t->timestamps();});
  Schema::create('settings',function(Blueprint $t){$t->string('setting_key',50)->primary();$t->string('setting_value',255)->default('');$t->timestamps();});
 }
 public function down(): void { foreach(['settings','stock_history','expenses','sale_items','sales','customers','products','categories'] as $name) Schema::dropIfExists($name); }
};
