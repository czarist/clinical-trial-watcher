<p align="center"><img src="docs/logo.svg" alt="Clinical Trial Finder" width="128"></p>

<h1 align="center">Clinical Trial Finder</h1>

<h3 align="center">ClinicalTrials.gov から臨床試験をインポートして検索し、フォロー中の試験が登録・変更されたときや募集を開始したときにメールで通知を受け取れます。</h3>

<p align="center">
  <a href="README.md">English</a> · <a href="README.pt-BR.md">Português (Brasil)</a> · <a href="README.es.md">Español</a> · <a href="README.zh-CN.md">简体中文</a> · <a href="README.zh-TW.md">繁體中文</a> · <a href="README.ja.md">日本語</a> · <a href="README.ko.md">한국어</a>
</p>

<p align="center">
  <img alt="PHP 8.6" src="https://img.shields.io/badge/PHP-8.6-777BB4?style=flat-square&logo=php&logoColor=white">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white">
  <img alt="Vue 3" src="https://img.shields.io/badge/Vue-3-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white">
  <img alt="TypeScript 7" src="https://img.shields.io/badge/TypeScript-7-3178C6?style=flat-square&logo=typescript&logoColor=white">
  <img alt="Node.js 26" src="https://img.shields.io/badge/Node.js-26-5FA04E?style=flat-square&logo=nodedotjs&logoColor=white">
  <img alt="npm 12.2.3" src="https://img.shields.io/badge/npm-12.2.3-CB3837?style=flat-square&logo=npm&logoColor=white">
  <img alt="MySQL 8.4" src="https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white">
  <img alt="Redis 8.10" src="https://img.shields.io/badge/Redis-8.10-FF4438?style=flat-square&logo=redis&logoColor=white">
  <img alt="Status: early development" src="https://img.shields.io/badge/status-early_development-orange?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0id2hpdGUiIGQ9Ik0yMi43IDE5bC05LjEtOS4xYy45LTIuMy40LTUtMS41LTYuOS0yLTItNS0yLjQtNy40LTEuM0w5IDYgNiA5IDEuNiA0LjdDLjQgNy4xLjkgMTAuMSAyLjkgMTIuMWMxLjkgMS45IDQuNiAyLjQgNi45IDEuNWw5LjEgOS4xYy40LjQgMSAuNCAxLjQgMGwyLjMtMi4zYy41LS40LjUtMS4xLjEtMS40eiIvPjwvc3ZnPg%3D%3D">
  <a href="https://github.com/czarist/clinical-trial-watcher/actions/workflows/ci.yml"><img alt="Tests" src="https://img.shields.io/github/actions/workflow/status/czarist/clinical-trial-watcher/ci.yml?branch=main&label=tests&logo=githubactions&logoColor=white&style=flat-square"></a>
  <a href="https://github.com/czarist/clinical-trial-watcher/actions/workflows/packages.yml"><img alt="Packages audit" src="https://img.shields.io/github/actions/workflow/status/czarist/clinical-trial-watcher/packages.yml?branch=main&label=packages&logo=dependabot&logoColor=white&style=flat-square"></a>
  <img alt="Tailwind CSS 4" src="https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white">
  <img alt="Font Awesome 7" src="https://img.shields.io/badge/Font%20Awesome-7-538DD7?style=flat-square&logo=fontawesome&logoColor=white">
  <img alt="AOS 2.3" src="https://img.shields.io/badge/AOS-2.3-1E88E5?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0iI2ZmZiIgZD0iTTEyIDJsNyA3aC00djZIOVY5SDV6Ii8%2BPHJlY3QgZmlsbD0iI2ZmZiIgeD0iNSIgeT0iMTciIHdpZHRoPSIxNCIgaGVpZ2h0PSIyIiByeD0iMSIgb3BhY2l0eT0iLjciLz48cmVjdCBmaWxsPSIjZmZmIiB4PSI3IiB5PSIyMC41IiB3aWR0aD0iMTAiIGhlaWdodD0iMS41IiByeD0iLjc1IiBvcGFjaXR5PSIuNCIvPjwvc3ZnPg%3D%3D">
  <img alt="Vite 8.3.8" src="https://img.shields.io/badge/Vite-8.3.8-646CFF?style=flat-square&logo=vite&logoColor=white">
  <img alt="Stripe" src="https://img.shields.io/badge/billing-Stripe-635BFF?style=flat-square&logo=stripe&logoColor=white">
  <img alt="Auth: JWT" src="https://img.shields.io/badge/auth-JWT-000000?style=flat-square&logo=jsonwebtokens&logoColor=white">
  <img alt="Docker 29.9.3" src="https://img.shields.io/badge/Docker-29.9.3-2496ED?style=flat-square&logo=docker&logoColor=white">
  <img alt="Nginx 1.30" src="https://img.shields.io/badge/Nginx-1.30-009639?style=flat-square&logo=nginx&logoColor=white">
  <img alt="Mailpit 1.34" src="https://img.shields.io/badge/Mailpit-1.34-0B6FB8?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0iI2ZmZiIgZD0iTTIgNWgyMHYxNEgyem0yIDJ2LjVsOCA1IDgtNVY3bC04IDV6Ii8%2BPC9zdmc%2B">
  <img alt="License: MIT" src="https://img.shields.io/badge/license-MIT-blue?style=flat-square&logo=opensourceinitiative&logoColor=white">
</p>

<p align="center">
  <a href="#機能">機能</a> ·
  <a href="#技術スタック">技術スタック</a> ·
  <a href="#クイックスタート">クイックスタート</a> ·
  <a href="#api">API</a> ·
  <a href="#仕組み">仕組み</a> ·
  <a href="#開発">開発</a> ·
  <a href="ROADMAP.md">ロードマップ</a> ·
  <a href="CHANGELOG.md">変更履歴</a>
</p>

## 機能

### ClinicalTrials.gov からのインポート

- **最初にレジストリ全体を、以降は変更分のみを取得。** `php artisan clinicaltrials:fetch` は本番の API v2（`https://clinicaltrials.gov/api/v2/studies`、TLS 検証あり）を読み込み、`nextPageToken` をたどってすべてのページを取得し、実行ごとに記録を残します。2回目以降の実行では、前回成功した実行以降に更新された試験だけを要求します。
- **毎日実行。** 03:00（`CLINICAL_TRIALS_SCHEDULE_TIME`）にスケジューラーが、実行できるすべての登録簿（運営者のキーや書面による許可を待っていないもの）のインポートをキューに追加します。`importer` ワーカーがキュー接続 `imports` で一度に1件ずつ実行します。この接続の `retry_after`（`IMPORTS_QUEUE_RETRY_AFTER`、6 時間 15 分）はインポートより長いため、長いインポートが二重に開始されることはありません。
- **繰り返し実行しても安全。** 試験は NCT 番号で照合されます。各試験とその関連リストは1つのトランザクションで保存され、すべてのリストは空のリストも含めて現在の内容に置き換えられます。失敗した試験はロールバックされてカウントされ、実行はそのまま続行されます。
- **失敗は明示的に扱われます。** レート制限（HTTP 429）、サーバーエラー、接続エラーは、指数バックオフで上限回数まで再試行されます。レジストリを読み込めなかった実行は失敗として記録され、コマンドはエラーで終了します。
- **変更は変更前と変更後の値とともに追跡されます。** 新しい試験は新規として記録され、ベースラインになります。以降のインポートでは、全体の募集状況、実施施設（追加、削除、または施設ごとの状況の変更）、開始日と完了日（元の精度を保持し、月までの日付は月のまま）、結果の公開が比較され、構造化された詳細として保存されます。実施施設のリストは施設名と所在地で比較されるため、レジストリ上の並び順が変わっただけでは変更として扱われません。各変更には安定したフィンガープリントがあるため、再試行や繰り返しのインポートで同じ変更が二重に記録・通知されることはありません。
- **部分的な日付は正規化されます**（`2024` → `2024-01-01`、`2024-06` → `2024-06-01`）。試験のペイロード全体は `raw_json` に保持されます。

### その他のレジストリ

さらに12のレジストリを `php artisan clinicaltrials:fetch --source=<key>` でインポートできます。毎日のスケジュールでもインポートされます。

| キー | レジストリ | 読み込み方法 | 差分取得 | 商用利用 |
|---|---|---|---|---|
| `ctis` | CTIS（EU/EEA） | ポータルの JSON API | あり（最終更新） | 可（EMA のクレジット表記） |
| `isrctn` | ISRCTN | XML API | あり（最終編集） | 可（CC BY / CC0） |
| `euctr` | EU Clinical Trials Register | プレーンテキストのエクスポート | 新規試験のみ | 可（レジストリのクレジット表記） |
| `drks` | DRKS（ドイツ） | JSON ダンプ。CC BY 4.0 のレコード（2025年以降に登録または更新）のみ。robots.txt（`Disallow: /*#downloadModal`、`Disallow: /*` と解釈される）は適用しません。ダンプは公開ダウンロードです。 | あり（最終更新） | 可（CC BY 4.0） |
| `reec` | REEC（スペイン） | REST API | 直近90日間の登録 | 可（AEMPS の出典表記） |
| `rebec` | ReBEC（ブラジル） | Web ページ | あり（最終承認） | 可（許可取得済み） |
| `renis` | RENIS（アルゼンチン） | XLSX ファイル | なし | 可（CC BY 4.0） |
| `health_canada` | Health Canada | JSON API | なし | 可（OGL Canada） |
| `tfda` | TFDA（台湾） | CSV の ZIP | なし | 可（Open Government Data License） |
| `ppb_kenya` | Pharmacy and Poisons Board（ケニア） | Web ページ | あり（承認日） | 可（許可取得済み） |
| `eda_egypt` | Egyptian Drug Authority | PDF | なし | 可（許可取得済み） |
| `moz_ukraine` | ウクライナ保健省の命令 | PDF の附属書 | 最新の命令 | 可（許可取得済み） |

さらに8つのインポーターが実装・テスト済みですが、レジストリが求めるものを運用者が用意するまでは無効のままです。

| キー | レジストリ | 読み込み方法 | 必要なもの | 商用利用 |
|---|---|---|---|---|
| `nci_cts` | NCI Clinical Trials Search API（米国、がん） | JSON API。試験は ClinicalTrials.gov のレコードにリンク | `REGISTRY_NCI_CTS_API_KEY` | 可（NCI のクレジット表記が必要） |
| `mfds` | MFDS 承認済み試験計画（韓国） | data.go.kr API | `REGISTRY_MFDS_SERVICE_KEY` | 可 |
| `cris` | CRIS（韓国） | data.go.kr API | `REGISTRY_CRIS_SERVICE_KEY` | 可（許可取得済み） |
| `anzctr` | ANZCTR（オーストラリア・ニュージーランド） | Web ページ | 書面による許可、`REGISTRY_PERMISSION_ANZCTR` | 可（許可取得済み） |
| `umin` | UMIN-CTR（日本） | 毎日の CSV ダンプ | 書面による許可、`REGISTRY_PERMISSION_UMIN` | 可（許可取得済み） |
| `hra` | HRA の研究概要（英国） | Web ページ | 書面による許可、`REGISTRY_PERMISSION_HRA` | 可（許可取得済み） |
| `sukl` | SÚKL（チェコ） | Web サイトの検索 API | 書面による許可、`REGISTRY_PERMISSION_SUKL` | 可（許可取得済み） |
| `orphanet` | Orphanet の臨床試験 | Orphadata の XML ダンプ | Orphanet-AISBL との契約、`REGISTRY_PERMISSION_ORPHANET` と `REGISTRY_ORPHANET_DUMP_URL` | 可（許可取得済み） |

キーが必要な API のマッピングは、キーを入手できなかったため、ドキュメントをもとに合成フィクスチャで作成しました。最初の本番実行で確認してください。UMIN のマッピングは 2026/12/06 のダンプと照合済みです。 EDA の PDF は固定の文字幅で読み取るため、列はどのページでも同じ位置に保たれます。2026/10/14 版のすべての行を公開された PDF と照合しました。新しいレイアウトでは語が列の間で移ることがあるため、EDA の記録に依拠する前に、公開された PDF を確認してください。

- **すべてのインポーターは法務レビューを通過しています。** レビューは各ソースクラスと [docs/registries-evaluation.md](docs/registries-evaluation.md)（第7節）に記録されており、同文書にはまだインポートできないレジストリとそれぞれに必要な事項（WHO ICTRP、UMIN-CTR、CRIS、ANZCTR、HRA など）も記載されています。
- **運営者はすべてのレジストリについて商用利用の許可を得ています。** そのため、すべてのレジストリのレコードが AI ダイジェストに含まれます。今後追加するレジストリで再利用の許可がないものは `commercialUse: false` とし、AI ダイジェストには含めません。
- **節度あるアクセス。** リクエストには連絡先アドレスを含む user agent（`REGISTRY_CONTACT`。ダウンロードと Web ページでは必須）を付け、ダウンロードと Web ページでは robots.txt の Crawl-delay に従い（Disallow ルールは適用しません。レジストリの公開ページのためです）、レジストリごとに一度に1件ずつ、少なくとも `REGISTRY_MIN_INTERVAL_MS` の間隔を空けて送信し、上限回数まで再試行します。ログイン、CAPTCHA、HTTP 401/403 に遭遇すると実行を停止します。その場合はレジストリに許可またはエクスポートを依頼してください。宣言された長さより短いダウンロードは再取得し、保存しません。TLS 証明書は常に検証します。レジストリのサーバーが中間証明書を送らない場合（RENIS）は、`resources/certificates/registry-intermediates.pem` の公開中間証明書でチェーンを補います。回避策は一切とりません。
- **ページの保存。** すべてのレスポンス本文は `ETag`/`Last-Modified` とともに保存される（`storage/app/registry-raw/`）ため、変更のないページは再ダウンロードされません。パーサーの修正後は `clinicaltrials:fetch --source=<key> --from-cache` で保存済みのページを再解析できます（繰り返す実行と同じ `--since` または `--full` を指定してください）。
- **公開されたままのレコード**（XML、CSV の行、Web ページ、PDF のテキスト）は各試験とともに保持され、正規化した内容が変わっていない試験は書き換えられません。
- **レイアウトの変化。** ダウンロードまたは Web ページで読み込むレジストリで、フル実行の解析件数が前回より大幅に少ない場合や、入力済みフィールドの割合が急落した実行は、理由とともに `partial` として記録されます。インポートが試験を削除することはありません。

### 重複登録

各レコードは所属するレジストリ（`source`）とそのレジストリでの識別子（`source_id`、レジストリごとに一意）を保持するため、同じレコードを再度インポートすると更新されます。レジストリは `config/registries.php` に一覧されています。

- **複数回登録された試験は1件として表示。** 各レコードのレジストリ識別子（自身の識別子と、ClinicalTrials.gov の副次 ID に含まれる ISRCTN 番号や EudraCT 番号など、レコードが参照する識別子）は正規化され（`ISRCTN 12345678` と `isrctn12345678` は同じ）、比較されます。識別子を共有するレコードはリンクされてグループにまとめられます。`config/registries.php` で最初に記載されているレジストリのレコードが表示され、それ以外はその試験の別登録として保持されます。スポンサーのプロトコル番号、助成金番号、タイトルが試験の統合に使われることはありません。
- **疑わしい一致は人が判断。** 同じレジストリの2つのレコードが識別子を共有する場合や、1つのレジストリのレコードを2件含むことになるグループは統合されず、そのリンクは `conflict` としてマークされます。運用者は `GET /api/admin/trial-links` でリンクを一覧し、確定または却下します。その判断は以降のインポートでも維持されます。共有していた識別子がなくなったリンクは削除され、グループが再計算されます。
- **1つの試験に1つのアラート。** 検索では各試験が1回だけ表示され、どの登録の変更も試験に対して照合されます。2つ目のレジストリが報告した同じ内容（そのレジストリへの試験の登場や同じ状況）が再度一致したり、メールで送られたりすることはありません。ダイジェストには試験ごとに1項目が含まれます。
- **既存データ。** アップグレード後に `php artisan trials:reconcile-duplicates` を一度実行して、保存済みの試験の識別子をインデックス化してください。インポートでは、保存する各試験についてこの処理が行われます。

### 検索

- ページ分割された検索で、タイトルと概要に含まれる語（MySQL 全文検索）、疾患・状態、キーワード、MeSH 用語、募集状況、フェーズ、試験の種類、登録簿(複数の登録簿に登録された試験はそのいずれでも一致します。Web アプリでは各登録簿の国旗付きボタン)、スポンサー、国、都市、開始日・初回公開日・最終更新日、結果の有無、地点からの距離で絞り込めます。
- 試験ページにはすべての関連リストが表示されます。実施施設、介入、群、評価項目、適格基準、識別子、共同研究者、MeSH 用語、PubMed へのリンク付きの文献、インポートで記録された状況の変更です。

### アラート

- アラートは保存済み検索です。各インポートの後、条件に一致する新規および更新された試験が記録されます。
- 試験ページから、その試験の主な疾患・状態のアラートを作成できます。その疾患・状態が入力済みの新しいアラートが開きます。
- メールは、試験が一致した時点ですぐに、または毎日・毎週のまとめとして送信されます。試験の募集開始などの状況の変更は、含めることも除外することもできます。
- 基本アラートは無料です。保存済み検索の上限はすべてのプランで同じです（`SAVED_SEARCH_LIMIT`、既定は 100）。以前のより低い上限を超えて作成された保存済み検索はそのまま保持されます。

### AI ダイジェスト（Pro AI と Team AI）

- 保存済み検索ごとに、下記の7言語のいずれかで、毎日または毎週の AI ダイジェストを設定できます。オフにしても基本アラートは引き続き動作します。
- ダイジェストは誰かが依頼したときだけ作成されます。アラートページの **AI ダイジェストを作成** ボタン（または `POST /api/alerts/{id}/digests`）は、保存済み検索の直近の丸1日または丸1週間を対象にします。キューで1回だけ作成され、ページに表示され、メールで送信されます。同じ期間をもう一度依頼すると、モデルを再度呼び出さずに同じ版が返されます。依頼はアカウントごとに1時間20回までです。
- バックエンドは、集計期間内に保存済み検索に一致した変更を選び出して件数を数え、保存済み検索の条件に基づいて順位を付けます（たとえば、検索で監視している国で新たに募集を開始した実施施設は、日付の変更より上位になります）。モデルが行うのは、記録された事実から各変更の短い事実ベースの要約を書くことだけです。
- 各ダイジェストには、保存済み検索、期間、一致した更新の件数、最も関連性の高い変更とその一致理由が表示され、試験ごとに NCT 番号、レジストリの更新日、ClinicalTrials.gov へのリンク（検証済みの NCT 番号からサーバーが生成）が示されます。欠けている事実は欠けていると明記され、最も関連性の高い更新だけを掲載している場合はその旨が表示されます。
- モデルに送られるのは公開レジストリの事実のみで、アカウント情報、メールアドレス、ユーザーのメモは送られません。モデルの回答は要求した変更に対応する JSON でなければならず、リンク、別の NCT 番号、適格性・治療・有効性に関する表現を含む要約は却下されます。
- AI がオフの場合、上限回数の再試行後も失敗した場合、または不正な出力が返された場合、ダイジェストは記録された変更から作成した事実ベースの要約を使用し、その理由（`ai_disabled`、`provider_error`、`invalid_output`）が配信回に記録されます。
- 要約は変更のバージョン、言語、プロンプトのバージョンごとにキャッシュされ、すべての購読者で再利用されます。関連性は保存済み検索ごとに計算されます。
- 各配信回には安定した識別子（受信者またはチーム、保存済み検索、期間）があり、受信者ごとに1件の配信行を持つため、スケジューラーの再実行やジョブの再試行で二重に送信されることはありません。送信前には、有料プランの利用権とチームのメンバーシップが改めて確認されます。
- 合成データによる2つのサンプル配信回を `/digests/samples` で、アカウントなしで閲覧できます。

### チーム（Team AI）

- Team AI の契約者は、1つのサブスクリプションで1つのチームを所有します。オーナーは登録済みユーザーをメールで招待し、招待されたユーザーは承諾した場合にのみ参加します。
- メンバーはチームの共有保存済み検索とダイジェストのレポートを閲覧でき、チームダイジェストをメールで受け取るかどうかを選べます。チーム、メンバー、共有検索を変更できるのはオーナーだけです。すべてのチーム用ルートでメンバーシップが確認されます。
- オーナーの Team AI サブスクリプションが終了すると、共有検索とレポートは一時停止されます。メンバー個人の AI ダイジェストは、そのメンバー自身のプランに従います。

### アカウント、プラン、課金

- メール確認付きの登録、JWT によるログイン、トークンの更新、ログアウト、パスワードのリセット、プロフィールとパスワードの変更。
- すべての保護されたルートでロールと権限を適用します：`view_clinical_trials`、`create_alerts`、`manage_users`、`manage_plans`、`manage_roles`、`manage_imports`。
- プラン（米ドル）：

  | プラン | 価格 | 内容 |
  |---|---|---|
  | Free | $0 | 検索、フィルター、試験の詳細、変更履歴、保存済み検索、基本メールアラート |
  | Pro AI | 月額 $19 | 自分の保存済み検索の AI ダイジェスト |
  | Team AI | 1チームあたり月額 $99 | 共有保存済み検索、共有 AI ダイジェスト、チームダイジェストごとのレポートページ |

- 新規アカウントはトライアルなしで Free から始まります。
- 有料プランは Stripe と Laravel Cashier で提供します。初回の契約には Stripe Checkout を使い、Pro AI と Team AI の間の切り替え（日割り計算あり）、期間終了時の解約、再開、Stripe カスタマーポータルに対応しています。Stripe の Webhook によってアカウントのプランが同期されます。解約後も、有料機能は支払い済み期間の終了まで利用できます。
- Basic、Pro、Enterprise はレガシープランです。販売は終了しており、AI 機能は付与されません。これらのプランの既存サブスクリプション、価格、Stripe の顧客はそのまま残され、契約者は引き続き解約、再開、カスタマーポータルの利用、現行プランへの移行ができます。

### Web アプリ

Laravel が配信する Vue 3 のシングルページアプリです。検索ページと試験ページ、一致した試験と AI ダイジェストの設定を含むアラート、AI ダイジェストのレポート、サンプルダイジェスト、チーム（メンバー、招待、共有検索）、アカウントとプラン、そしてユーザー・プラン・ロール・インポートの管理画面を備えています。すべてのページは Tailwind CSS 4 のユーティリティで組まれており、スマートフォンでも使えます。小さな画面では、メニューと検索フィルターがパネルとして開きます。

訪問者は公開サイトを閲覧できます：ホーム（`/`）、料金（`/pricing`、プランテーブルから取得）、データソース（`/sources`：試験をインポートできる各登録簿とそのライセンスおよび帰属表示を閲覧者の言語で表示）、利用規約（`/terms`）、プライバシーポリシー（`/privacy`）、Cookie ポリシー（`/cookies`）で、すべての言語に対応します。法的文書には EU/EEA、英国、ブラジル、米国、カナダ、日本、韓国、中国本土、台湾、スペイン語圏ラテンアメリカの節があります。利用規約の準拠法の節では、各言語がその言語圏の法域と現地の消費者救済手段を最初に記載します。運営者の情報は `LEGAL_*` 設定（`config/legal.php` を参照）から表示されます。登録時にはこれらへの同意が必要で、同意したバージョン（`legal.version`）と日時がアカウントに保存されます。Cookie バナーは任意のブラウザストレージ（端末に記憶する言語と、ライト・ダーク・システムのカラーテーマ）を使う前に同意を求め、Global Privacy Control シグナルは拒否として扱われます。Public Sans フォントはアプリ自身が配信するため、ページは第三者から何も読み込みません。 ホームページには SVG イラスト、架空のデータで描いた製品プレビュー、AI で生成した装飾画像（`public/images/`）、アプリのスクリーンショット（`public/images/screenshots/`。架空のデータを入れた QA データベースに対して `E2E_BASE_URL=<QA サーバー> node scripts/capture-screenshots.mjs` で再生成）を表示します。各セクションは画面に入ると AOS でアニメーションしますが、訪問者が視差効果を減らす設定にしている場合は動きません。

### 言語

Web アプリ、API メッセージ、メール、AI ダイジェストは、英語（既定）、ブラジルポルトガル語、スペイン語、簡体字中国語、繁体字中国語、日本語、韓国語で利用できます。

- Web アプリは、ブラウザーの言語が提供されていればその言語で起動し（それ以外は英語）、ヘッダー、ログインページ、アカウントページに言語メニューがあります。日付、数値、価格は選択した言語の形式で表示されます。
- 各アカウントは言語（`locale`）を保存します。登録時に設定され、メニューまたは `PUT /api/account/locale` で変更できます。メール（確認、パスワードのリセット、アラート、チームへの招待）は受信者の言語で送られ、AI ダイジェストはその保存済み検索に設定された言語を使います。
- API は `Accept-Language` ヘッダー（Web アプリは常に送信します）の言語で応答し、該当しない場合は英語にフォールバックします。レスポンスには `Content-Language` が含まれます。
- レジストリのデータ（試験のタイトル、概要、疾患・状態、実施施設）はレジストリの言語のままです。試験ページでは、タイトル、概要、疾患・状態、適格基準をインターフェースの言語に機械翻訳するよう依頼でき、いつでも原文に戻せます。すべてのアカウントで無料、機械翻訳と表示され（基準は原文です）、保存されて同じ言語の読者全員で共有され、レジストリのテキストが変わると翻訳し直されます。自前でホストする [LibreTranslate](https://github.com/LibreTranslate/LibreTranslate)（AGPL-3.0）を専用の `translator` コンテナで動かします。`docker-compose --profile translation up -d translator` で起動し、`TRANSLATION_ENABLED=true` を設定してください。新しい翻訳はアカウントごとに制限され（`TRANSLATION_PER_USER_PER_HOUR`、30）、長い適格基準は `TRANSLATION_MAX_CHARS`（試験ごとに 20000 文字）で切り詰められます。

翻訳は、バックエンドでは `lang/<locale>/` と `lang/<locale>.json`、Web アプリでは `resources/js/i18n/locales/` にあります。英語が原文で、他の言語にキーやプレースホルダーの欠落があるとテストが失敗します。

> 試験データは公開レジストリから取得したものです。医学的助言、治療の推奨、または試験に参加できる人についての判断ではありません。

## 技術スタック

2026-11-23 時点でインストールされているバージョンです。制約は `composer.json` と `package.json` にあります。

| レイヤー | 技術 |
|---|---|
| 言語とフレームワーク | PHP 8.6、Laravel 13.43 |
| データベース | MySQL 8.4 LTS（データ、全文検索、キュー、セッション） |
| キャッシュ | Predis 3.7 経由の Redis 8.10（キャッシュ、レート制限、JWT ブラックリスト） |
| 認証 | `tymon/jwt-auth` 2.3 による JWT |
| 課金 | Laravel Cashier 16.11 経由の Stripe |
| HTTP クライアント | ClinicalTrials.gov API 用の Guzzle 8.6（Laravel HTTP クライアント） |
| メール | Laravel Mail と通知（`MAIL_MAILER`、ローカル開発では SMTP で Mailpit に送信。受信箱は `http://localhost:8025`） |
| Web アプリ | Vue 3.5、Vue Router 5.5、Pinia 4.1、TypeScript 7.0、Tailwind CSS 4.3、Font Awesome 7.3 Free、flag-icons 7.6、AOS 2.3（スクロールアニメーション）、Public Sans（`public/fonts/` から配信） |
| フロントエンドのビルド | Vite 8.3、`laravel-vite-plugin` 3.2、`@vitejs/plugin-vue` 6.0 |
| PHP のテストと品質 | PHPUnit 13.4、Mockery 1.6、Faker 1.24、Collision 8.9、Laravel Pint 1.32、Ignition 2.13（エラーページ） |
| フロントエンドのテストと品質 | Vitest 5.1、Vue Test Utils 2.6、jsdom 31、`vue-tsc` 3.3（`@typescript/typescript6` 6.0 上で実行） |
| ツール | Composer 2.11、Node.js 26、npm 12.2.3、Laravel Tinker 3.2 |
| コンテナ | Docker Compose：PHP-FPM、キューワーカー、インポートワーカー、スケジューラー、MySQL、Redis、nginx 1.30、Node.js（Vite） |
| CI | GitHub Actions |
| AI | OpenAI 互換の任意の Chat Completions API（Laravel HTTP クライアント経由、任意） |
| 外部サービス | ClinicalTrials.gov API v2、Stripe、OpenAI 互換の AI プロバイダー、PubMed（PMID によるリンク） |

Laravel Breeze 2.4 と Laravel Sail 1.71 は Laravel のスケルトンから開発用依存関係としてインストールされていますが、使用していません。このアプリは独自の Vue フロントエンドを持ち、独自の Docker Compose ファイルで動作します。`.ts` ファイルは TypeScript 7 がチェックします。TypeScript 7 のネイティブコンパイラーには `vue-tsc` が必要とする JavaScript API がもうないため、`npm run typecheck:vue` は公式の TypeScript 6 パッケージ `@typescript/typescript6` 上で `vue-tsc` を実行して（`scripts/vue-tsc.cjs`）`.vue` ファイルをチェックします。`npm run typecheck` は両方を実行します。phpredis 拡張機能はまだ PHP 8.6 でビルドできないため、Redis には Predis を使っています。`@vue/test-utils` が脆弱なバージョンの `glob` と `minimatch` にまだ依存しているため、`package.json` でこれらを修正済みのバージョンに上書きしています。

## クイックスタート

### 必要なもの

- Docker と Docker Compose
- ホストでポート `8000`（Web）、`3306`（MySQL）、`5173`（Vite）、`8025`（Mailpit）が空いていること。または `.env` で別のポートを設定すること（`APP_PORT`、`FORWARD_DB_PORT`、`VITE_PORT`、`FORWARD_MAILPIT_UI_PORT`）

### スタックの起動

```sh
cp .env.example .env
docker-compose up -d --build
docker-compose exec app php artisan db:seed
docker-compose exec app php artisan clinicaltrials:fetch --max-pages=1
```

`.env.example` には、`docker-compose.yml` で使われるデータベースの値があらかじめ設定されています。起動時に `app` コンテナは MySQL を待ち、Docker ボリューム `vendor` が空か `composer.lock` が変わったときに `composer install` を実行し(PHP の依存関係はバインドマウントではなくこのボリュームに置かれ、Docker Desktop でもリクエストが速く保たれます。ホストの `vendor/` は更新されないため、エディターが参照する場合はそこでも `composer install` を実行してください)、`APP_KEY` と `JWT_SECRET` が空なら生成し、マイグレーションを実行します。`queue` と `scheduler` コンテナはキューに入ったジョブと毎日のスケジュールを実行し、`redis` はキャッシュを保持し、`node` コンテナは Vite の開発サーバーを動かします。

`http://localhost:8000` を開き、シードされた管理者 `admin@admin.com` / `password` でログインします。この認証情報はローカル開発専用です。アプリが送るメール（確認、パスワードリセット、アラート、ダイジェスト、招待）はすべて実際のメールボックスではなく、`http://localhost:8025` の Mailpit 受信箱に届きます。

`--max-pages=1` は最初の1ページ分（100件の試験）をインポートします。これを付けないと、初回の実行でレジストリ全体を読み込むため、数時間かかります。

開発サーバーを動かす代わりに Web アプリをビルドするには：`docker-compose run --rm node npm run build`。

### その他のレジストリの設定

`.env` の `REGISTRY_CONTACT` に、レジストリの運営者が連絡できる URL またはメールアドレスを設定します。これがないと、ダウンロードや Web ページによるインポートは実行されません。`Dockerfile` の変更を取り込んだ後は（PDF のレジストリ用に `poppler-utils` をインストールします）、`docker-compose up -d --build` でイメージを再ビルドします。その後、レジストリを1つずつインポートします。例：`docker-compose exec app php artisan clinicaltrials:fetch --source=isrctn --max-pages=1`。

管理パネルの **レジストリへのアクセス** ページには、レジストリごとにまだ足りないもの（キー、書面による許可、有料利用の確認）、連絡先、取るべき手順が表示されます。運営者のキーが必要なレジストリは、`REGISTRY_<KEY>_SERVICE_KEY` または `REGISTRY_<KEY>_API_KEY` からキーを読み込みます（`.env.example` を参照）。書面による許可が必要なレジストリは、`REGISTRY_PERMISSION_<KEY>=true` で許可が記録されるまで無効のままです。これはレジストリから書面で許可を得た後にのみ設定してください。

### 課金の設定

検索と基本アラートは Stripe なしで動作します。課金は、まず Stripe のサンドボックス（テストモード）で設定してすべてのフローを確認し、live キーは最後に設定します。

**サンドボックス（テストモード）**

1. Stripe Dashboard でサンドボックスを作成し、テストキー（`pk_test_…`、`sk_test_…`）を `.env` の `STRIPE_KEY` と `STRIPE_SECRET` にコピーします。コミットしないでください。
2. `docker-compose exec app php artisan billing:create-test-prices` を実行します。サンドボックスに Pro AI（$19.00）と Team AI（$99.00）の USD 月額価格を一度だけ作成し（2 回目以降は lookup key で同じ価格を見つけます）、live キーは拒否し、`.env` に設定する `STRIPE_PRICE_PRO_AI` と `STRIPE_PRICE_TEAM_AI` の行を表示します。
3. `docker-compose exec app php artisan billing:check-prices` を実行します。ID をプランにコピーし、各価格が有効で、そのプランの金額を USD で毎月請求するものかをチェックします。問題があれば失敗し、その内容を示します。Checkout でも同じチェックが行われ、一致しない価格は拒否されます。
4. Stripe CLI で Webhook を受信します。`docker-compose --profile stripe up -d stripe` は Cashier が扱うイベントを `/stripe/webhook` に転送します。`docker-compose --profile stripe run --rm stripe listen --print-secret` が表示する署名シークレットを `STRIPE_WEBHOOK_SECRET` に設定します。
5. Stripe のテストカード（有効期限は任意の将来の日付、CVC は任意）で確認します。`4242 4242 4242 4242` は支払い成功、`4000 0025 0000 3155` は 3-D Secure を要求、`4000 0000 0000 0341` は登録できますが次の請求で失敗します（支払い失敗）。チェックアウト、Pro AI と Team AI の切り替え、解約、再開、支払い失敗を試し、サブスクリプション、AI 機能、チームのワークスペースが各 Webhook に従うことを確認します。
6. サンドボックスの設定でカスタマーポータル（支払い方法、請求書、解約）を有効にし、運営者に必要な領収書と税の設定を行います。ポータルでは一時停止とメールアドレスの変更をオフのままにします。アプリには一時停止の状態がなく、メールアドレスはアプリのアカウントのものだからです。税を徴収するには、Stripe Tax（事業所の住所と税務登録）を有効にしてから `BILLING_AUTOMATIC_TAX=true` を設定します。Checkout が税を計算し、請求先住所を求め、税務番号を受け付けます。Stripe Tax が無効の間は `false` のままにしてください。そうしないと Stripe が Checkout を拒否します。ブラジルで登録された Stripe アカウントでは Stripe Tax を利用できません。価格は税込みです（`billing.tax_behavior` = `inclusive`）。税を別途加算する価格は `billing:check-prices` が報告します。

**本番への切り替え**

1. Stripe アカウントを有効化します。live モードで同じ商品と価格を作成し、ポータル、領収書、税の設定を繰り返します。サンドボックスの設定は引き継がれません。
2. `STRIPE_KEY`、`STRIPE_SECRET`、`STRIPE_PRICE_PRO_AI`、`STRIPE_PRICE_TEAM_AI` を live の値に置き換え、`billing:check-prices` を再度実行します。
3. `docker-compose exec app php artisan cashier:webhook --url=https://<your-host>/stripe/webhook` で本番の Webhook（Cashier のイベント）を作成し、その署名シークレットを `STRIPE_WEBHOOK_SECRET` に設定します。Stripe CLI はローカル開発専用です。
4. 実際のカードで一度購入し、全体の流れを確認してから返金します。

既存のサブスクリプション：マイグレーション `2026_11_24_000001_add_free_and_ai_plans` は、Basic、Pro、Enterprise を、価格、Stripe の価格 ID、サブスクリプション、顧客を変更せずにレガシーとしてマークします。レガシープランの契約者はそのプランを維持し、これまでどおり請求されますが、AI 機能はありません。Webhook が引き続きそれらのサブスクリプションと照合できるよう、レガシープランの `stripe_price_id` は設定したままにしてください（管理画面のプランページ）。新しいプランへの対応付けは不要です。旧来の14日間の登録トライアル期間中のアカウントは、現在 Free を使用します。

### AI の設定

AI ダイジェストはプロバイダーなしでも動作し、その場合は事実ベースの要約を使います。モデルに要約を書かせるには、`.env` に次を設定します。

```sh
AI_DIGESTS_ENABLED=true
AI_BASE_URL=https://api.openai.com/v1   # any OpenAI-compatible API
AI_API_KEY=...                          # server-side only
AI_MODEL=...                            # a model name the provider accepts
# Checked with Z.ai GLM: AI_BASE_URL=https://api.z.ai/api/paas/v4 and AI_MODEL=glm-5.3
```

上限：`AI_TIMEOUT`（秒、30）、`AI_RETRIES`（2）と `AI_RETRY_SLEEP_MS`（2000）、`AI_MAX_INPUT_CHARS`（1リクエストあたり 12000 文字）、`AI_MAX_OUTPUT_TOKENS`（1200）、`AI_DIGEST_MAX_ITEMS`（1ダイジェストあたり10件の試験）。ログには各ダイジェストの状態、所要時間、キャッシュヒット、トークン数が記録されますが、API キーやモデルの入出力は記録されません。運用者は `GET /api/admin/digests` で、各配信回の生成方法（`ai`、`partial`、`fallback`）とフォールバックの理由を確認できます。

AI ダイジェストはスケジュール実行されないため、モデルは誰かが依頼したダイジェストに対してのみ呼び出されます。依頼されたダイジェストは `queue` コンテナが作成して送信します。オペレーターは `php artisan digests:dispatch daily|weekly` で、ある期間のすべての版を手動でキューに追加することもできます。

### ローカルでの確認

1. シードされた管理者でログインし、1ページ分の試験をインポートします（上記参照）。
2. アラートページでアラートを作成します。Free で動作します。AI ダイジェストのセクションには、サンプルダイジェストとアップグレードの操作が表示されます。
3. `http://localhost:8000/digests/samples` を開いて、2つのサンプル配信回を確認します。
4. Stripe がない場合は、有料画面を試すために Tinker で手動でアカウントにプランを付与します。たとえば、`stripe_status` が `active` で、Pro AI または Team AI の `plan_id` を持つローカルの `subscriptions` 行を作成します。次に AI ダイジェストをオンにし、もう一度インポートを実行してから アラートページで **AI ダイジェストを作成** を押す（昨日または先週が対象）か、`php artisan digests:dispatch daily --end=tomorrow` を実行します（この場合、期間に今日が含まれます）。`MAIL_MAILER=log` の場合、ダイジェストのメールは `storage/logs/laravel.log` に書き出され、レポートは AI ダイジェストのページに表示されます。

## API

すべてのルートは `/api` の下にあり、JSON を返します。保護されたルートには `Authorization: Bearer <access_token>` が必要です。

| メソッド | ルート | アクセス | 説明 |
|---|---|---|---|
| `POST` | `/auth/register` | 公開 | アカウントを作成（`locale` は任意、省略時はリクエストの言語）。トークンを返す（201）。`accept_terms` への同意が必須 |
| `POST` | `/auth/login` | 公開、1分あたり5回まで | トークン、または認証情報が無効な場合は HTTP 401 |
| `POST` | `/auth/refresh` | トークン | 新しいトークン |
| `POST` | `/auth/logout` | トークン | トークンを無効化（204） |
| `GET` | `/auth/me` | トークン | 現在のユーザー、ロール、権限、課金の概要 |
| `POST` | `/auth/forgot-password` | 公開 | リセット用リンクをメールで送信 |
| `POST` | `/auth/reset-password` | 公開 | メールで届いたトークンで新しいパスワードを設定 |
| `GET` | `/auth/verify-email/{user}/{hash}` | 署名付きリンク | メールアドレスを確認し、Web アプリにリダイレクト |
| `POST` | `/auth/email/verification-notification` | トークン | 確認用リンクを再送信 |
| `PUT` | `/account/profile`, `/account/password` | トークン | 名前とメールアドレス、またはパスワードを変更 |
| `PUT` | `/account/locale` | トークン | アカウントの言語を変更（`locale`：`en`、`pt_BR`、`es`、`zh_CN`、`zh_TW`、`ja`、`ko`） |
| `GET` | `/trials` | `view_clinical_trials` | 検索（試験ごとに1件の結果。各結果にその `registry`、`registry_url`、規約が求める `attribution` を含む）。フィルターは下記（レジストリのキーである `source[]` を含む）、`sort`、`page`、`per_page`（最大 100） |
| `GET` | `/trials/{nct_id}` | `view_clinical_trials` | すべての関連リスト、正規化された `identifiers`、別登録（`also_registered_as`、または別のレコードの下に表示されるレコードでは `duplicate_of`）を含む試験 |
| `GET` | `/trials/{source}/{source_id}` | `view_clinical_trials` | レジストリのキー（例: `umin`）とそのレジストリでの識別子で任意の試験を取得します。内容は上の行と同じです。Web アプリは NCT 番号のない記録にこのルートを使います。 |
| `GET` | `/trials/{source}/{source_id}/translations/{locale}` | `view_clinical_trials` | 保存済みの試験テキストの `locale`（例: `pt_BR`）への機械翻訳。現在のテキストの翻訳がなければ 404 |
| `POST` | `/trials/{source}/{source_id}/translations/{locale}` | `view_clinical_trials` | 試験テキストを `locale` に翻訳して保存（無料、1時間あたりの上限あり）。すでにその言語なら `same_language: true`。翻訳が無効か翻訳サービスが応答しない場合は 503 |
| `GET` `POST` | `/alerts` | `create_alerts`、確認済みメール | 保存済み検索の一覧または作成。チームの共有検索には `team_id`（オーナーが作成し、メンバーは一覧を取得） |
| `GET` `PATCH` `DELETE` | `/alerts/{id}` | オーナー。チームメンバーは共有検索を閲覧可 | 保存済み検索の取得・変更・削除。`ai_digest_enabled`、`ai_digest_frequency`（`daily`、`weekly`）、`ai_digest_language`（`en`、`pt_BR`、`es`、`zh_CN`、`zh_TW`、`ja`、`ko`）を含む |
| `GET` | `/alerts/{id}/matches` | オーナー、チームメンバー | 一致した試験 |
| `POST` | `/alerts/{id}/digests` | オーナー、チームメンバー。Pro AI または Team AI | 直近の丸1日または丸1週間の AI ダイジェストを依頼します。作成中は `pending` の版とともに 202、すでに `generated` または `empty` の場合は 200 を返します。同じ期間には常に同じ版が返されます。保存済み検索が一時停止中、または AI ダイジェストがオフの場合は 422。1時間20回まで |
| `GET` | `/plans` | 公開 | Free、Pro AI、Team AI と USD 価格および機能 |
| `GET` | `/digests/samples` | 公開 | 合成データによる2つのサンプルダイジェスト配信回 |
| `GET` | `/registries` | 公開 | 試験をインポートできる登録簿（ライセンス、帰属表示、規約へのリンク付き） |
| `GET` | `/legal` | 公開 | 運営者の情報、法的文書のバージョンと確認状況 |
| `GET` | `/digests`, `/digests/{id}` | 確認済みメール。受信者またはチームメンバー | ダイジェストの配信回（チームの場合は `?team_id=`）と、その内容を含むレポート |
| `GET` `POST` | `/teams` | 確認済みメール | 自分のチーム。チームを作成（Team AI） |
| `GET` `PATCH` `DELETE` | `/teams/{id}` | メンバー（閲覧）、オーナー（変更、削除） | メンバーを含むチーム |
| `PATCH` | `/teams/{id}/membership` | メンバー | チームダイジェストをメールで受け取るかどうか |
| `POST` `DELETE` | `/teams/{id}/invitations`, `/teams/{id}/invitations/{invitation}` | オーナー | 登録済みユーザーをメールで招待。招待を取り消す |
| `DELETE` | `/teams/{id}/members/{user}` | オーナー、または退出するメンバー本人 | メンバーを削除 |
| `GET` `POST` | `/team-invitations`, `/team-invitations/{id}/accept`, `/team-invitations/{id}/decline` | 招待されたユーザー | 自分のメールアドレス宛ての招待。承諾または辞退 |
| `GET` | `/billing` | 確認済みメール | 有効なプランとサブスクリプション |
| `POST` | `/billing/plan` | 確認済みメール | プランを選択。支払いが必要な場合は `checkout_url` を返す |
| `POST` | `/billing/cancel`, `/billing/resume` | 確認済みメール | 期間終了時に解約、またはサブスクリプションを継続 |
| `GET` | `/billing/portal` | 確認済みメール | Stripe カスタマーポータルの URL |
| `GET` `PATCH` | `/admin/users`, `/admin/users/{id}` | `manage_users` | ユーザーの一覧。ロールとプランの変更 |
| `GET` `POST` `PATCH` `DELETE` | `/admin/plans`, `/admin/plans/{id}` | `manage_plans` | レガシーを含むすべてのプラン。プランの管理 |
| `GET` `PUT` | `/admin/roles`, `/admin/permissions`, `/admin/roles/{id}/permissions` | `manage_roles` | ロールの権限を管理 |
| `GET` `POST` | `/admin/imports` | `manage_imports` | インポートの実行履歴。インポートをキューに追加（202） |
| `GET` | `/admin/digests` | `manage_imports` | 状態、生成方法、フォールバックの理由、指標を含むダイジェスト配信回（内容は含まない） |
| `GET` | `/admin/registries` | `manage_imports` | レジストリごとに、そのデータを使うために足りないもの（`status`: `active`、`confirmation_advised`、`paid_use_unconfirmed`、`needs_key`、`needs_permission`）、連絡先、変更すべき設定とそれぞれが設定済みかどうか（値は返さない）、ライセンス、最後のインポート。加えて、まだインポートできないレジストリ。Web アプリの 管理 > レジストリへのアクセス に表示 |
| `GET` | `/admin/trial-links` | `manage_imports` | レジストリ識別子を共有するレコード間のリンク。`status` = `conflict`（既定）、`auto`、`confirmed`、`rejected` |
| `PATCH` | `/admin/trial-links/{id}` | `manage_imports` | リンクを確定または却下（`status`：`confirmed` または `rejected`）。レコードは再グループ化される |

検索フィルター：`q`、`condition`、`keyword`、`mesh_term`、`sponsor`、`country`、`city`、`status[]`、`phase[]`、`study_type[]`、`has_results`、`start_date_from`/`_to`、`first_posted_from`/`_to`、`last_update_from`/`_to`、および `latitude` + `longitude` + `radius_km`。`sort` には `-last_update_post_date`（既定）、`last_update_post_date`、`±start_date`、`±study_first_post_date`、`±brief_title`、`relevance` を指定できます。

トークンがない、または無効な場合は 401、権限がない場合や他のユーザー・チームのレコードの場合は 403、プランなしで有料機能（AI ダイジェスト、チームワークスペース）を使った場合は 402、保存済み検索の上限に達した場合は 403、入力が無効な場合はフィールドごとのエラー付きで 422 を返します。

```sh
TOKEN=$(curl -s -X POST http://localhost:8000/api/auth/login -H "Content-Type: application/json" \
  -d '{"email":"admin@admin.com","password":"password"}' | jq -r .access_token)

curl "http://localhost:8000/api/trials?condition=asthma&status[]=RECRUITING&country=Brazil" \
  -H "Authorization: Bearer $TOKEN" -H "Accept: application/json"
```

## 仕組み

```text
Import:  scheduler → ImportClinicalTrialsJob → ClinicalTrialImporter
           → ClinicalTrialsGovClient (pages, retries) → StudyMapper → ClinicalTrialSynchronizer (one transaction per study)
           → ClinicalTrialsImported event → MatchAlertsJob → AlertMatcher → AlertNotifier (email)
Digests: user request (POST /alerts/{id}/digests) → DigestRequester → GenerateDigestJob → DigestGenerator (identity, lock, entitlement)
           → DigestBuilder (DigestRanker, ChangeSummarizer → AiProvider or factual text) → DigestDeliverer (email)
API:     nginx → PHP-FPM (Laravel) → routes/api.php → Form Request → controller → service
Web app: Laravel serves resources/views/app.blade.php → Vue 3 + Vue Router + Pinia → /api
```

- `app/Services/ClinicalTrials/Import/` にはインポート処理があります。各レジストリは `StudyRegistryClient` と `StudyPayloadMapper` を持つ `RegistrySource`（`app/Services/Registries/`）で、`clinicaltrials:fetch --source=<key>` で1つを選びます（既定は `clinicaltrials_gov`）。レジストリごとに独自の増分カーソルを持ちます。マッパーはペイロードの純粋関数で、永続化はシンクロナイザーが担当します。
- `app/Services/Registries/` には、レジストリの一覧（`SourceRegistry`）、識別子の正規化（`IdentifierParser`）、重複排除（`DuplicateLinker`、各試験のトランザクション内で実行）があります。インポーターがレジストリにアクセスする唯一の手段は `Fetching/RegistryFetcher` です。`Parsing/` には HTML、CSV、XLSX、PDF テキスト、固定幅テーブルのリーダーがあり、`Sources/<Registry>/` には各インポーター（法務レビュー付きのソース、クライアント、マッパー）があります。
- `app/Services/ClinicalTrials/Search/` は、`AppServiceProvider` に登録された小さな `TrialFilter` クラス群から検索を組み立てます。アラートも同じ条件とフィルターを再利用します。
- `app/Services/ClinicalTrials/Changes/` には、試験の追跡対象となる事実と、それらを比較する純粋な `ChangeDetector` があります。
- `app/Services/Alerts/` は保存済み検索の上限を適用し、インポート結果を照合してメールを送信します。`app/Services/Billing/` にはプランのルールと `Entitlements` があり、Stripe には `SubscriptionGateway` インターフェースを通じてアクセスします。`app/Services/Teams/` はチームと招待を管理します。
- `app/Services/Digests/` はダイジェストを作成します。モデルには `AiProvider` インターフェース（`OpenAiCompatibleProvider`）を通じてアクセスします。
- `app/Http/` ではコントローラーを薄く保ちます。Form Request が検証し、サービスが判断し、API Resource が JSON を整形します。
- Docker スタックは8つのサービスで構成されます：`app`（PHP 8.6 FPM）、`queue`、`importer`（登録簿のインポート）、`scheduler`、`mysql`（MySQL 8.4）、`redis`（Redis 8.10。キャッシュストアで、レートリミッターと JWT ブラックリストにも使用）、`nginx`、`node`（Node.js 26 と Vite）。phpredis 拡張機能はまだ PHP 8.6 でビルドできないため、Laravel は Predis（`REDIS_CLIENT=predis`）を通じて Redis と通信します。

## 開発

```sh
docker-compose exec app php artisan test
docker-compose exec app php artisan test --coverage-clover=storage/app/coverage.xml --coverage-text
docker-compose exec app php scripts/check-coverage.php storage/app/coverage.xml 80
docker-compose exec app ./vendor/bin/pint --test
docker-compose run --rm node npm run typecheck
docker-compose run --rm node npm test
docker-compose exec app php artisan registries:check-health
npm run test:e2e:install
npm run test:e2e
npm run test:performance
```

ローカルのブラウザテストでは `E2E_BASE_URL` を独立した QA サーバーに設定し、PHPUnit の `clinical_saas_test` とは別のデータベースを使用します。シード前に `STRIPE_PRICE_PRO_AI=price_e2e_pro_ai` と `STRIPE_PRICE_TEAM_AI=price_e2e_team_ai` を設定します。これらは合成 ID で、チェックアウトは Playwright が捕捉します。`DatabaseSeeder`、`QualityGateSeeder` の順に実行します。テストは 1 worker、英語ロケールで実行します。CI 失敗時のトレース、スクリーンショット、サーバーログは `playwright-failures` に 7 日間保存します。このスイートは CI で実行し、main で通過しています。

環境変数で QA を設定する場合は `php artisan serve --no-reload` で起動し、HTTP プロセスにその設定を引き継いでください。

ヘルスチェックは設定済みの本番 adapter で最小限の読み取りを行い、応答構造を検証します。研究データは書き込みません。[registry-health.yml](.github/workflows/registry-health.yml) は毎日 UTC 00:00 と 12:00 に実行され、手動実行もできます。このジョブは Redis サービスを持たず、`.env.example` がキャッシュのホストを `redis` にしているため、`CACHE_STORE=array` を設定します。このジョブは PDF レジストリ用に `poppler-utils` をインストールします。提供元に既知の障害があるソースは、理由とともに `registries.health.degraded`（`config/registries.php`、TFDA は 2026-12-14 から、Health Canada は 2026-12-04 から）に記載します。そのソースもチェックされ、失敗は `"outcome":"degraded"` と `known_issue` の理由で報告されますが、実行全体は失敗しません。CI は `storage/app/coverage.xml` をアップロードし、PHP の行・メソッド・クラスのカバレッジに 80% のゲートを適用します。main の CI（実行 46685531942）では 94.19%、81.20%、90.74%であり、3つのバックエンドゲートはすべて通過しています。Web 関数のカバレッジは `coverage/web/index.html` に別途出力します。

Playwright と k6 は破棄可能な QA 環境だけを対象にしてください。E2E と performance workflow は隔離された MySQL サービスに合成データを投入します。production では `QualityGateSeeder` を実行しないでください。`npm run test:performance` の前に k6 をインストールしてください。GitHub Actions は週次の performance summary を `performance-baseline` artifact として保存するよう設定されています（毎週月曜 UTC 05:00、または手動実行）。この workflow はまだ Actions で実行されていません。

- PHP のテストは専用の MySQL データベース `clinical_saas_test` で実行されます。このデータベースは、MySQL ボリュームの初回作成時に `docker/mysql/init/` によって作成されます。既存のボリュームの場合は、一度だけ作成してください：`docker-compose exec mysql mysql -uroot -proot -e "CREATE DATABASE clinical_saas_test; GRANT ALL ON clinical_saas_test.* TO 'clinical_user'@'%';"`。
- インポートのテストは `Http::fake()` と `tests/Fixtures/` に記録された API レスポンスを使います。課金のテストは `Tests\Fakes\FakeSubscriptionGateway` を、ダイジェストのテストは `Tests\Fakes\FakeAiProvider` を使い、メールはフェイクにしています。`tests/Feature/Mail/EmailContentTest.php` は、すべてのメールを 7 言語で `array` メーラーから送信し、件名、本文、リンク、翻訳されたメールテンプレートを確認します。テストが ClinicalTrials.gov、Stripe、AI プロバイダーを呼び出すことはありません。
- GitHub Actions：`.github/workflows/packages.yml` は Composer と npm のロックファイルを監査し（*packages* バッジ）、`.github/workflows/ci.yml` は `main` への push、pull request、タグ、手動実行で Pint、PHP テスト、型チェック、Vue テスト、ビルドを実行します。`.github/workflows/security.yml` は CodeQL、Semgrep、Gitleaks、依存関係監査を実行し、`registry-health.yml` は毎日 2 回ソースを確認、`performance.yml` は週次で k6 ベースラインを記録します。ブランチは `dev` → `hom` → `main` です。2026-12-01、修正済みの Symfony 8.1 lock は `composer audit` と `npm audit` を通過しました。main では CI（実行 46700146269）、Packages（実行 46700146112）、Security（実行 46700146046）が成功しています。2026-12-06 に `minimatch` 11.0.10 で `npm audit` の新しい勧告（GHSA-3924-r96c-gp9w）を解消し、main で CI（実行 47615965422）、Packages（実行 47615965413）、Security（実行 47615965300）が成功しました。

スキーマは `database/migrations/` のマイグレーションだけで定義されます。スキーマを変更するたびに新しいマイグレーションを追加し、実行済みのマイグレーションは編集しないでください。 `database/schema/mysql-schema.sql` はこれらのマイグレーションのスナップショットです。空のデータベースでは `php artisan migrate` がこれを読み込み、それより新しいマイグレーションだけを実行するため、Docker Desktop でのテスト用データベースの準備が約 7 分から約 1.5 分に短縮されます。データは含まれないため、新規インストールでは引き続き `php artisan db:seed` でプラン、ロール、権限を作成してください。読み込みのため、アプリのイメージには Oracle の MySQL 8.4 クライアントが入っています。マイグレーションを追加したら、テスト用データベースから更新してください: `docker-compose exec -e DB_DATABASE=clinical_saas_test app php artisan schema:dump`。

## プロジェクト構成

```text
app/
  Console/Commands/      clinicaltrials:fetch, trials:reconcile-duplicates, alerts:send-digests, digests:dispatch, billing:check-prices, billing:create-test-prices
  Enums/                 statuses, phases, permissions, alert and digest frequency, team role
  Http/                  Controllers/Api (and Admin/), Requests/, Resources/, Middleware/
  Jobs/, Events/, Listeners/, Notifications/, Policies/
  Models/                User, Role, Permission, Plan, Subscription, Alert, AlertMatch, ImportRun,
                         Team, TeamMember, TeamInvitation, Digest, DigestItem, DigestDelivery, ChangeSummary
  Models/ClinicalTrials/ ClinicalTrial, its related lists and ClinicalTrialChange
  Services/              Auth/, ClinicalTrials/{Import,Search,Changes}, Registries/{Fetching,Parsing,Sources,...},
                         Alerts/, Billing/, Teams/, Digests/, Ai/, Admin/
config/                  clinicaltrials.php, registries.php, billing.php, ai.php, auth.php, jwt.php
lang/                    API, email and digest text per language (en, pt_BR, es, zh_CN, zh_TW, ja, ko)
database/                migrations/, factories/, seeders/
docs/                    logo, registries evaluation
resources/js/            Vue app: pages/, components/, stores/, api/, i18n/ (catalogs per language)
routes/                  api.php, web.php (web app), console.php (schedule)
tests/                   Feature/, Unit/, Fixtures/
```

## データソース

試験データは、米国国立医学図書館（U.S. National Library of Medicine）が運営する [ClinicalTrials.gov](https://clinicaltrials.gov/) から取得しています。記録は登録された試験を説明するもので、医学的助言ではありません。試験の詳細に依拠する前に、必ず公式の記録を確認してください。その他のレジストリは[その他のレジストリ](#その他のレジストリ)に一覧されており、各レジストリのデータは出典を明記して表示されます。[docs/registries-evaluation.md](docs/registries-evaluation.md) には、調査したすべてのレジストリの法務レビューが記録されています。

## ライセンス

[MIT](LICENSE-MIT)。
