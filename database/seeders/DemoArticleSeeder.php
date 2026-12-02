<?php

namespace Database\Seeders;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Enums\Category;
use Illuminate\Database\Seeder;

class DemoArticleSeeder extends Seeder
{
    public function run(): void
    {
        $authors = $this->seedAuthors();
        $articleCount = 50;
        $featuredIndex = fake()->numberBetween(0, $articleCount - 1);

        for ($i = 0; $i < $articleCount; $i++) {
            $name = fake()->sentence(10);
            $author = fake()->randomElement($authors);
            $category = fake()->randomElement(Category::cases());
            $read_time = fake()->numberBetween(4, 15);
            $views = fake()->numberBetween(50, 2000);
            $cover_image = null;
            $content = fake()->sentence(500, 1000);
            $description = fake()->paragraphs(2, true);

            Article::updateOrCreate(
                ['name' => $name],
                [
                    'user_id' => $author->id,
                    'name' => $name,
                    'description' => $description,
                    'content' => $content,
                    'category' => $category->value,
                    'cover_image' => $cover_image,
                    'read_time' => $read_time,
                    'is_active' => true,
                    'is_featured' => $i === $featuredIndex,
                    'views' => $views,
                ]
            );
        }
    }

    private function seedAuthors(): array
    {
        $authors = [];
        $authorCount = 5;

        $authors[] = User::create(
            [
                'email' => "user@blogs.ph",
                'first_name' => 'JOHN',
                'middle_name' => 'DOE',
                'last_name' => 'SMITH',
                'password' => bcrypt('password'),
            ]
        );

        for ($i = 0; $i < $authorCount; $i++) {
            $firstName = fake()->firstName();
            $middle_name = fake()->firstName();
            $lastName = fake()->lastName();
            $email = strtolower($firstName . '.' . $lastName . '@blogs.ph');

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'first_name' => strtoupper($firstName),
                    'middle_name' => strtoupper($middle_name),
                    'last_name' => strtoupper($lastName),
                    'password' => bcrypt('password'),
                ]
            );

            $authors[] = $user;
        }

        return $authors;
    }
}
