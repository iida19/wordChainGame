# Word Chain Game

PHPで作成したしりとりWebアプリです。

## チェック内容
- ひらがな以外の文字がないか
- "ー"（長音）が二つ以上ないか
- 前の言葉の後ろの文字とつながっているか
- "ん"で終わっていないか
- ↑ "ん"で終わっていた場合、ゲームオーバー

## 使い方
1. Tomcatを起動
2. ブラウザでアプリへアクセス
3. しりとりを開始（最初は"しりとり"からスタート）
4. ゲームオーバーになるまで続ける

## 使用技術
- PHP
- HTML/CSS
- CSVファイル読み込み・書き込み
- Git/GitHub

## 学習内容
- PHP
- CSS
- Git/GitHub

## 今後の更新予定
- 「その言葉は存在するの？」ボタン
- 複数人で参加した際、順番通りに回す機能
- コードのリファクタリング

## スクリーンショット

### ゲーム開始画面
![ゲーム開始](word-chain-game/screenshots/wordChain_toppage.png)

### ゲームオーバー画面
![ゲームオーバー](word-chain-game/screenshots/wordChain_gameover.png)
