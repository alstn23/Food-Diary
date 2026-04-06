# 🍽️ Calorie Lens

> 사진 한 장으로 식단을 기록하는 스마트 식단 관리 웹 앱

카카오 소셜 로그인으로 간편하게 시작하고, 식사 사진을 업로드해 아침·점심·저녁·간식을 날짜별로 관리할 수 있습니다.

---

## 📸 주요 기능

- **카카오 소셜 로그인** — 별도 회원가입 없이 카카오 계정으로 즉시 시작
- **식단 기록** — 식사 사진 업로드 + 아침 / 점심 / 저녁 / 간식 분류
- **날짜별 조회** — 주간 바 및 달력 모달로 과거 식단 탐색
- **식단 삭제** — 잘못 기록한 식단 개별 삭제
- **음식 검색 API** — 공공 데이터 포털 식품 영양성분 DB 연동
- **친구 피드** *(DB 구조 준비됨)* — 친구의 식단 피드 조회

---

## 🛠️ 기술 스택

| 구분 | 사용 기술 |
|------|-----------|
| Backend | PHP 8.x (MVC 패턴) |
| Database | MySQL (PDO) |
| Frontend | Tailwind CSS CDN |
| 인증 | Kakao OAuth 2.0 |
| 외부 API | 공공데이터포털 식품영양성분 DB |
| 파일 업로드 | PHP 내장 파일 처리 |

---

## 📁 프로젝트 구조

```
project-root/
├── index.php                  # 라우터 (진입점)
├── controllers/
│   ├── AuthController.php     # 카카오 OAuth 처리
│   ├── MainController.php     # 메인 홈 / 로그아웃
│   ├── RecordController.php   # 식단 기록 / 삭제
│   ├── UserController.php     # 회원가입 (이메일)
│   └── ApiController.php     # 음식 검색 API 프록시
├── models/
│   ├── Database.php           # PDO 연결
│   ├── Meal.php               # 식단 CRUD
│   └── User.php               # 유저 / 친구 관리
├── views/
│   ├── login.php              # 로그인 페이지
│   ├── main.php               # 홈 (식단 목록 + 달력)
│   ├── record.php             # 식단 기록 폼
│   └── register.php          # 회원가입 페이지
└── uploads/                   # 업로드된 식사 사진 저장 디렉토리
```

---

## ⚙️ 설치 및 실행

### 1. 저장소 클론

```bash
git clone https://github.com/your-username/calorie-lens.git
cd calorie-lens
```

### 2. 데이터베이스 설정

MySQL에서 데이터베이스를 생성하고 아래 테이블을 만드세요.

```sql
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    kakao_id    VARCHAR(50)  UNIQUE,
    email       VARCHAR(100) UNIQUE,
    password    VARCHAR(255),
    username    VARCHAR(50)  NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE meals (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    image_path  VARCHAR(255),
    meal_type   ENUM('breakfast','lunch','dinner','snack') NOT NULL,
    calories    FLOAT DEFAULT 0,
    carbs       FLOAT DEFAULT 0,
    protein     FLOAT DEFAULT 0,
    fat         FLOAT DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE friends (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    friend_id   INT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (friend_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 3. 환경 설정

`models/Database.php`를 열고 DB 접속 정보를 수정하세요.

```php
private $host     = '127.0.0.1';
private $db_name  = 'your_db_name';      // ← 변경
private $username = 'your_db_user';      // ← 변경
private $password = 'your_db_password';  // ← 변경
```

### 4. 카카오 앱 설정

[Kakao Developers](https://developers.kakao.com/)에서 앱을 생성한 뒤:

1. **플랫폼 > Web** — 사이트 도메인 등록 (예: `http://localhost:8000`)
2. **카카오 로그인 > Redirect URI** 등록: `http://localhost:8000/auth/kakao`
3. **동의항목** — 닉네임 필수 동의 설정

이후 아래 두 곳에 REST API 키를 입력하세요.

```php
// controllers/AuthController.php
private $client_id = 'YOUR_KAKAO_REST_API_KEY';

// views/login.php (href 속성 내 client_id 파라미터)
client_id=YOUR_KAKAO_REST_API_KEY
```

### 5. 공공데이터포털 API 설정 *(선택)*

[공공데이터포털](https://www.data.go.kr/)에서 **식품영양성분 DB** API 키를 발급받아 입력하세요.

```php
// controllers/ApiController.php
$api_key = 'YOUR_PUBLIC_DATA_API_KEY';
```

### 6. uploads 디렉토리 권한 설정

```bash
mkdir -p uploads
chmod 755 uploads
```

### 7. 서버 실행

```bash
# PHP 내장 서버 (개발용)
php -S localhost:8000

# 또는 Apache/Nginx + PHP-FPM 환경에서 document root를 프로젝트 루트로 지정
```

브라우저에서 `http://localhost:8000` 접속 후 카카오로 시작하기를 누르면 됩니다.

---

## 🔗 API 엔드포인트

| Method | URL | 설명 |
|--------|-----|------|
| GET | `/` | 홈 (오늘 또는 날짜별 식단) |
| GET | `/login` | 로그인 페이지 |
| GET | `/auth/kakao` | 카카오 OAuth 콜백 |
| GET | `/logout` | 로그아웃 |
| GET/POST | `/record` | 식단 기록 페이지 / 저장 |
| POST | `/delete-meal` | 식단 삭제 |
| GET | `/api/search?query=검색어` | 음식 영양 정보 검색 |

---

## 🚧 알려진 제한 사항 / 향후 개선 예정

- 현재 음식 검색 결과가 식단에 자동 반영되지 않음 (영양소 수동 연동 필요)
- 친구 추가 UI 미구현 (DB 테이블만 준비됨)
- 이메일/비밀번호 회원가입 라우트가 `index.php`에 미등록

---

## 📄 라이선스

This project is licensed under the MIT License.
