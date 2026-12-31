<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Log</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/main.js" defer></script>
</head>

<body>
  <header class="site-header">
    <h1 class="site-title">Study Log</h1>
  </header>
  <div class="layout">
    <aside class="sidebar">
      <nav class="category-nav" aria-label="カテゴリ">
        <ul class="category-list">
          <li><button type="button">すべて</button></li>
          <li><button type="button">フロントエンド</button></li>
          <li><button type="button">バックエンド</button></li>
          <li><button type="button">データベース</button></li>
          <li><button type="button">インフラ</button></li>
          <li><button type="button">その他</button></li>
        </ul>
      </nav>
    </aside>
    <main class="main-content">
      <section class="progress-section">
        <h2>学習進捗</h2>

        <div class="progress-summary">
          <label for="learning-progress">全体の進捗率</label>
          <span class="progress-rate">17%</span>
        </div>

        <progress
          id="learning-progress"
          class="progress-bar"
          value="1"
          max="6"></progress>

        <ul class="status-summary">
          <li>全技術：6件</li>
          <li class="status-not-started">未学習：3件</li>
          <li class="status-in-progress">学習中：2件</li>
          <li class="status-completed">完了：1件</li>
        </ul>
      </section>
      <section class="filter-section" aria-label="検索・絞り込み">
        <form class="filter-form" method="get">
          <label for="keyword">技術名</label>
          <input
            type="search"
            id="keyword"
            name="keyword"
            placeholder="技術名を検索...">

          <label for="status">ステータス</label>
          <select id="status" name="status">
            <option value="">すべて</option>
            <option value="not_started">未学習</option>
            <option value="in_progress">学習中</option>
            <option value="completed">完了</option>
          </select>

          <button type="submit">検索</button>
        </form>
      </section>
      <section class="technology-section">
        <h2>技術一覧</h2>

        <table class="technology-table">
          <thead>
            <tr>
              <th scope="col">ステータス</th>
              <th scope="col">技術名</th>
              <th scope="col">カテゴリ</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="status-completed">完了</td>
              <td>HTML</td>
              <td>フロントエンド</td>
            </tr>
            <tr>
              <td class="status-in-progress">学習中</td>
              <td>CSS</td>
              <td>フロントエンド</td>
            </tr>
            <tr>
              <td class="status-in-progress">学習中</td>
              <td>PHP</td>
              <td>バックエンド</td>
            </tr>
            <tr>
              <td class="status-not-started">未学習</td>
              <td>MySQL</td>
              <td>データベース</td>
            </tr>
            <tr>
              <td class="status-not-started">未学習</td>
              <td>Linux</td>
              <td>インフラ</td>
            </tr>
            <tr>
              <td class="status-not-started">未学習</td>
              <td>AWS</td>
              <td>インフラ</td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>

</html>