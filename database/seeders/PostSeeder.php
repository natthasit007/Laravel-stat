<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Course Overview (main = 1)
        Post::create([
            'image' => 'images/course-overview.jpg',
            'main' => '1',
            'title' => 'หลักสูตรวิศวกรรมซอฟต์แวร์',
            'content' => 'หลักสูตรวิศวกรรมซอฟต์แวร์เป็นหลักสูตรที่ออกแบบมาเพื่อผลิตบัณฑิตที่มีความเชี่ยวชาญด้านการพัฒนาซอฟต์แวร์และเทคโนโลยีสารสนเทศ โดยเน้นการเรียนรู้ทั้งด้านทฤษฎีและปฏิบัติจริง เพื่อให้นักศึกษาสามารถออกแบบ วิเคราะห์ และพัฒนาซอฟต์แวร์ที่มีคุณภาพสูงได้',
            'position' => null,
            'category' => null,
            'video_url' => 'https://www.youtube.com/watch?v=example1',
            'event_date' => null,
            'role' => null
        ]);

        // Career Options (main = 2, category = career)
        Post::create([
            'image' => '',
            'main' => '2',
            'title' => 'นักพัฒนาซอฟต์แวร์',
            'content' => 'พัฒนาและออกแบบซอฟต์แวร์ตามความต้องการของลูกค้า โดยใช้ภาษาโปรแกรมต่างๆ เช่น Java, Python, C++ ฯลฯ',
            'position' => null,
            'category' => 'career',
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        Post::create([
            'image' => '',
            'main' => '2',
            'title' => 'นักวิเคราะห์ระบบ',
            'content' => 'วิเคราะห์และออกแบบระบบซอฟต์แวร์ให้เหมาะสมกับความต้องการขององค์กรหรือลูกค้า',
            'position' => null,
            'category' => 'career',
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        // Laboratory (main = 2, category = lab)
        Post::create([
            'image' => 'images/lab1.jpg',
            'main' => '2',
            'title' => 'ห้องปฏิบัติการพัฒนาซอฟต์แวร์',
            'content' => 'ห้องปฏิบัติการที่ใช้สำหรับการพัฒนาซอฟต์แวร์และโปรเจกต์ต่างๆ ด้วยเครื่องคอมพิวเตอร์ที่ทันสมัย',
            'position' => null,
            'category' => 'lab',
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        Post::create([
            'image' => 'images/lab2.jpg',
            'main' => '2',
            'title' => 'ห้องปฏิบัติการระบบเครือข่าย',
            'content' => 'ห้องปฏิบัติการที่ใช้สำหรับการเรียนรู้และทดลองเกี่ยวกับระบบเครือข่ายและเซิร์ฟเวอร์',
            'position' => null,
            'category' => 'lab',
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        // Faculty (main = 3)
        Post::create([
            'image' => 'images/teacher1.jpg',
            'main' => '3',
            'title' => 'ดร. สมชาย ใจดี',
            'content' => 'ผู้เชี่ยวชาญด้านการพัฒนาเว็บแอปพลิเคชันและฐานข้อมูล มีประสบการณ์ในการสอนมากกว่า 10 ปี',
            'position' => 'หัวหน้าสาขา',
            'category' => null,
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        Post::create([
            'image' => 'images/teacher2.jpg',
            'main' => '3',
            'title' => 'ผศ. สมหญิง ศรีสวัสดิ์',
            'content' => 'เชี่ยวชาญด้านปัญญาประดิษฐ์และวิทยาการข้อมูล มีผลงานวิจัยที่ได้รับการยอมรับในระดับนานาชาติ',
            'position' => 'รองหัวหน้าสาขา',
            'category' => null,
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        // Special Faculty/Researchers (main = 3, category = guest_speaker or research)
        Post::create([
            'image' => 'images/guest1.jpg',
            'main' => '3',
            'title' => 'ดร. จอห์น สมิธ',
            'content' => 'นักวิจัยจากบริษัทเทคโนโลยีชั้นนำของโลก มีประสบการณ์ในด้านการพัฒนาแอปพลิเคชันมือถือมากกว่า 15 ปี',
            'position' => 'ผู้เชี่ยวชาญพิเศษ',
            'category' => 'guest_speaker',
            'video_url' => null,
            'event_date' => null,
            'role' => null
        ]);

        // Student Highlights (main = 4)
        Post::create([
            'image' => 'images/activity1.jpg',
            'main' => '4',
            'title' => 'โครงการพัฒนาซอฟต์แวร์เพื่อสังคม',
            'content' => 'นักศึกษาชั้นปีที่ 3 ได้ร่วมมือกันพัฒนาแอปพลิเคชันเพื่อช่วยเหลือชุมชนในพื้นที่ห่างไกล',
            'position' => null,
            'category' => null,
            'video_url' => null,
            'event_date' => '2025-05-15',
            'role' => null
        ]);

        Post::create([
            'image' => 'images/activity2.jpg',
            'main' => '4',
            'title' => 'การแข่งขันพัฒนาเว็บไซต์ระดับมหาวิทยาลัย',
            'content' => 'ทีมนักศึกษาได้รับรางวัลชนะเลิศในการแข่งขันพัฒนาเว็บไซต์ประจำปีของมหาวิทยาลัย',
            'position' => null,
            'category' => null,
            'video_url' => null,
            'event_date' => '2025-03-20',
            'role' => null
        ]);

        // Alumni (main = 5)
        Post::create([
            'image' => 'images/alumni1.jpg',
            'main' => '5',
            'title' => 'นาย วิชัย พัฒน์ธนกุล',
            'content' => 'ผู้ร่วมก่อตั้งบริษัทเทคโนโลยีที่ได้รับการลงทุนจากนักลงทุนชั้นนำระดับโลก',
            'position' => 'CEO & Co-founder',
            'category' => null,
            'video_url' => null,
            'event_date' => null,
            'role' => 'ผู้ประกอบการ'
        ]);

        Post::create([
            'image' => 'images/alumni2.jpg',
            'main' => '5',
            'title' => 'นางสาว สุนิสา รุ่งเรือง',
            'content' => 'นักพัฒนาซอฟต์แวร์อาวุโสที่บริษัทเทคโนโลยีชั้นนำของประเทศ',
            'position' => 'Senior Software Engineer',
            'category' => null,
            'video_url' => null,
            'event_date' => null,
            'role' => 'นักพัฒนา'
        ]);
    }
}
