use App\Models\Role;

$adminRole = Role::where('name', 'admin')->first();

User::create([
    'username' => 'admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role_id' => $adminRole->id,
    'status' => 'active',
]);