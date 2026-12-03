import { defineConfig } from "cypress";
import { execFileSync } from "child_process";

export default defineConfig({
  e2e: {
    baseUrl: "http://127.0.0.1:8000",
    viewportWidth: 1280,
    viewportHeight: 800,
    defaultCommandTimeout: 10000,
    setupNodeEvents(on, config) {
      on("task", {
        /**
         * Membuat token reset password yang valid melalui Laravel Password Broker
         * setelah user mengirimkan permintaan pada halaman /password/forgot.
         */
        createPasswordResetUrl({ email }) {
          const phpCode = `
            require 'vendor/autoload.php';
            $app = require 'bootstrap/app.php';
            $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
            $user = App\\Models\\User::where('email', ${JSON.stringify(email)})->first();
            if (!$user) { echo ''; exit(1); }
            $token = Illuminate\\Support\\Facades\\Password::broker()->createToken($user);
            echo route('password.reset', ['token' => $token, 'email' => $user->email], false);
          `;
          const output = execFileSync("php", ["-r", phpCode], {
            cwd: process.cwd(),
            encoding: "utf8",
          }).trim();
          return output;
        },

        /**
         * Memastikan akun uji terverifikasi dan mengembalikan ID-nya (untuk keperluan
         * test yang membutuhkan akun aktif tanpa mengganggu state database lainnya).
         */
        ensureVerifiedUser({ email, password, name, nim, major, whatsapp_no }) {
          const phpCode = `
            require 'vendor/autoload.php';
            $app = require 'bootstrap/app.php';
            $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
            $user = App\\Models\\User::firstOrCreate(
              ['email' => ${JSON.stringify(email)}],
              [
                'name' => ${JSON.stringify(name)},
                'nim' => ${JSON.stringify(nim)},
                'major' => ${JSON.stringify(major)},
                'whatsapp_no' => ${JSON.stringify(whatsapp_no)},
                'role' => 'admin',
                'password' => Illuminate\\Support\\Facades\\Hash::make(${JSON.stringify(password)}),
                'email_verified_at' => now(),
              ]
            );
            if (!$user->email_verified_at) {
              $user->email_verified_at = now();
              $user->save();
            }
            echo $user->id;
          `;
          const output = execFileSync("php", ["-r", phpCode], {
            cwd: process.cwd(),
            encoding: "utf8",
          }).trim();
          return Number(output);
        },

        /**
         * Memastikan minimal 1 produk aktif tersedia untuk akun uji (untuk Comment/Favorites).
         */
        ensureUserProduct({ email }) {
          const phpCode = `
            require 'vendor/autoload.php';
            $app = require 'bootstrap/app.php';
            $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
            $user = App\\Models\\User::where('email', ${JSON.stringify(email)})->first();
            if (!$user) { echo ''; exit(1); }
            $product = App\\Models\\Product::where('user_id', $user->id)->first();
            if (!$product) {
              $product = App\\Models\\Product::create([
                'user_id' => $user->id,
                'name' => 'Produk Uji Cypress',
                'description' => 'Deskripsi produk uji otomatis Cypress untuk verifikasi fitur.',
                'price' => 50000,
                'stock' => 5,
                'category' => 'Preloved',
                'condition' => 'Used - Good',
              ]);
            }
            echo $product->id;
          `;
          const output = execFileSync("php", ["-r", phpCode], {
            cwd: process.cwd(),
            encoding: "utf8",
          }).trim();
          return Number(output);
        },

        /**
         * Memastikan katalog memiliki variasi produk untuk pengujian Filter & Sort.
         */
        ensureCatalogVariety({ email }) {
          const phpCode = `
            require 'vendor/autoload.php';
            $app = require 'bootstrap/app.php';
            $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
            $user = App\\Models\\User::where('email', ${JSON.stringify(email)})->first();
            if (!$user) { echo ''; exit(1); }
            $samples = [
              ['name' => 'Buku Kalkulus Preloved', 'category' => 'Preloved', 'price' => 25000, 'stock' => 2, 'condition' => 'Used - Good'],
              ['name' => 'Jaket Kampus Preloved', 'category' => 'Preloved', 'price' => 120000, 'stock' => 1, 'condition' => 'Used - Pristine'],
              ['name' => 'Nasi Goreng Kampus', 'category' => 'Food', 'price' => 15000, 'stock' => 10, 'condition' => '-'],
            ];
            foreach ($samples as $s) {
              App\\Models\\Product::firstOrCreate(
                ['user_id' => $user->id, 'name' => $s['name']],
                array_merge($s, ['description' => 'Produk uji filter dan sort Cypress.'])
              );
            }
            echo 'ok';
          `;
          return execFileSync("php", ["-r", phpCode], {
            cwd: process.cwd(),
            encoding: "utf8",
          }).trim();
        },
      });

      return config;
    },
  },
});
