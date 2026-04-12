# 🍽️ Calorie Lens

식사 사진을 기록하고 친구들과 공유하는 PHP 기반 식단 기록 웹 애플리케이션입니다.  
카카오 소셜 로그인을 지원하며, 공유방을 통해 친구들과 함께 식단을 확인할 수 있습니다.

---

## 📌 주요 기능

- **카카오 소셜 로그인** — 카카오 OAuth2를 통한 간편 로그인 및 자동 회원가입
- **식사 기록** — 아침 / 점심 / 저녁별 식사 사진 업로드 및 기록 (하루 각 1회)
- **앨범** — 날짜별로 내 식사 기록을 사진 앨범 형태로 조회
- **공유방** — 초대 코드 기반으로 친구와 함께하는 공유방 생성 및 참여
- **피드** — 공유방에 공유된 친구들의 식사 사진 모아보기
- **프로필 설정** — 프로필 이미지 변경

---

## 🗂️ 프로젝트 구조

```
├── index.php                  # 라우터 (프론트 컨트롤러)
├── config.php                 # DB / 카카오 API 설정 (직접 생성 필요)
├── config.example.php         # 설정 파일 예시
├── controllers/
│   ├── AuthController.php     # 카카오 OAuth 콜백 처리
│   ├── MainController.php     # 메인 페이지 / 로그아웃
│   ├── RecordController.php   # 식사 기록 / 삭제 / 공유
│   ├── FriendController.php   # 공유방 생성 / 참여 / 조회
│   ├── AlbumController.php    # 앨범 조회
│   ├── FeedController.php     # 피드 조회
│   └── UserController.php     # 프로필 설정
├── models/
│   ├── Database.php           # PDO DB 연결
│   ├── Meal.php               # 식사 데이터 CRUD
│   ├── Room.php               # 공유방 / 멤버 관리
│   └── User.php               # 유저 조회 / 수정
├── views/                     # PHP 뷰 파일
└── uploads/
    └── profiles/              # 업로드된 프로필 이미지 저장
```

---

## ⚙️ 설치 및 실행

### 요구 사항

- PHP 8.0 이상
- MySQL 5.7 이상
- PHP `curl`, `pdo_mysql` 확장 모듈 활성화

### 1. 저장소 클론

```bash
git clone https://github.com/YOUR_USERNAME/calorie-lens.git
cd calorie-lens
```

### 2. 설정 파일 생성

```bash
cp config.example.php config.php
```

`config.php`를 열어 아래 항목을 채워주세요.

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'calorie_lens');
define('DB_USER', 'YOUR_DB_USERNAME');
define('DB_PASS', 'YOUR_DB_PASSWORD');

define('KAKAO_CLIENT_ID', 'YOUR_KAKAO_REST_API_KEY');
define('KAKAO_REDIRECT_URI', 'http://localhost:8000/auth/kakao');
```

### 3. 데이터베이스 세팅

MySQL에서 아래 테이블을 생성합니다.

```sql
CREATE DATABASE calorie_lens CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calorie_lens;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kakao_id VARCHAR(50) UNIQUE NOT NULL,
    username VARCHAR(100) NOT NULL,
    profile_image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE meals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    meal_type ENUM('breakfast', 'lunch', 'dinner', 'snack') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    invite_code VARCHAR(50) UNIQUE NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE room_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL,
    user_id INT NOT NULL,
    nickname VARCHAR(100) DEFAULT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE meal_shares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meal_id INT NOT NULL,
    room_id INT NOT NULL,
    shared_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (meal_id) REFERENCES meals(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);
```

### 4. 카카오 앱 설정

[Kakao Developers](https://developers.kakao.com)에서 애플리케이션을 등록하고, **REST API 키**를 `config.php`에 입력합니다.  
카카오 앱의 **Redirect URI**에 아래 주소를 등록해주세요.

```
http://localhost:8000/auth/kakao
```

### 5. 서버 실행

```bash
php -S localhost:8000
```

브라우저에서 `http://localhost:8000` 으로 접속합니다.

---

## 🔗 라우팅 구조

| URI | 메서드 | 설명 |
|---|---|---|
| `/` | GET | 메인 (오늘의 식사 조회) |
| `/login` | GET | 로그인 페이지 |
| `/auth/kakao` | GET | 카카오 OAuth 콜백 |
| `/logout` | GET | 로그아웃 |
| `/record` | GET / POST | 식사 기록 |
| `/delete-meal` | POST | 식사 삭제 |
| `/share` | GET / POST | 식사 공유방에 공유 |
| `/album` | GET | 내 식사 앨범 |
| `/feed` | GET | 친구 피드 |
| `/friends` | GET | 공유방 목록 |
| `/create-room` | POST | 공유방 생성 |
| `/join` | GET / POST | 초대 코드로 공유방 참여 |
| `/room` | GET | 공유방 상세 조회 |
| `/settings` | GET / POST | 프로필 설정 |

---

## 🛠️ 기술 스택

- **Backend** — PHP 8 (MVC 패턴, 프론트 컨트롤러)
- **Database** — MySQL + PDO
- **Auth** — 카카오 OAuth 2.0
- **Frontend** — PHP 뷰 템플릿

---

## 📝 라이선스

This project is for personal/educational use.
