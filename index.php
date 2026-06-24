<?php $page = 'home'; require __DIR__ . '/includes/header.php'; ?>

<main>
  <!-- HERO -->
  <section class="hero" aria-label="หน้าหลัก VeloraCraft">
    <div class="status-bar">
      <span class="status-dot"></span>
      Server Online 6-8 hours/day
    </div>
    <h1>VeloraCraft</h1>
    <p class="hero-sub">เซิร์ฟเวอร์ Minecraft สุดอลังการ รองรับทั้ง Java &amp; Bedrock<br>สร้าง สำรวจ และผจญภัยในจักรวาลแห่งจินตนาการ</p>

    <div class="hero-ips" role="list" aria-label="IP Address เซิร์ฟเวอร์">
      <div class="ip-card" role="listitem">
        <div class="ip-edition">☕ Java Edition</div>
        <div class="ip-address">worry-carey.gl.joinmc.link</div>
        <button class="copy-btn" onclick="copyIP('worry-carey.gl.joinmc.link', this)" aria-label="คัดลอก IP Java Edition">📋 คัดลอก IP</button>
      </div>
      <div class="ip-card" role="listitem">
        <div class="ip-edition">🪨 Bedrock Edition</div>
        <div class="ip-address">
          interested-racks.gl.at.ply.gg<br>
          <small style="color:var(--purple-glow)">Port: 4324</small>
        </div>
        <button class="copy-btn" onclick="copyIP('interested-racks.gl.at.ply.gg', this)" aria-label="คัดลอก IP Bedrock Edition">📋 คัดลอก IP</button>
      </div>
    </div>

    <div class="hero-btns">
      <a href="support.php" class="btn-primary">🎮 วิธีเข้าเล่น</a>
      <a href="vote.php" class="btn-secondary">⭐ โหวตรับรางวัล</a>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="section" aria-labelledby="features-title">
    <h2 class="section-title" id="features-title">ทำไมต้อง VeloraCraft?</h2>
    <p class="section-sub">เซิร์ฟเวอร์ที่สร้างมาเพื่อความสนุกและประสบการณ์ที่ดีที่สุด</p>
    <div class="divider"></div>
    <div class="features-grid">
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">🌌</span>
        <h3>Java &amp; Bedrock</h3>
        <p>เล่นได้ทุกแพลตฟอร์ม ทั้ง PC, Mobile, Console เชื่อมต่อหากันได้ ไม่มีข้อจำกัด รองรับ Crossplay เต็มรูปแบบ</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">⚔️</span>
        <h3>เนื้อหาหลากหลาย</h3>
        <p>Survival, PvP, Creative และโหมดพิเศษอีกมากมาย อัปเดตเนื้อหาสม่ำเสมอ ไม่มีเบื่อ</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">🛡️</span>
        <h3>ปลอดภัย Anti-Cheat</h3>
        <p>ระบบป้องกันโกงแบบเรียลไทม์ เล่นอย่างยุติธรรม ไม่มี Hacker มารบกวนความสนุกของคุณ</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">👥</span>
        <h3>ชุมชนที่อบอุ่น</h3>
        <p>ทีมงานดูแลใกล้ชิด ช่วยเหลือผู้เล่นตลอดเวลา ไม่ว่าจะมีปัญหาอะไร เรายินดีช่วยเสมอ</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">🎁</span>
        <h3>รางวัลและ Vote</h3>
        <p>โหวตรับ Item พิเศษฟรีทุกวัน รางวัลแจกทุกเดือน ยิ่งเล่นยิ่งได้รับสิทธิพิเศษมากขึ้น</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">🔮</span>
        <h3>Server เสถียร 24/7</h3>
        <p>Server ออนไลน์ตลอด 24 ชั่วโมง Uptime สูง Ping ต่ำ เล่นได้ต่อเนื่องไม่สะดุด</p>
      </div>
    </div>
  </section>

  <!-- HOW TO JOIN -->
  <section class="section" style="padding-top:0" aria-labelledby="join-title">
    <h2 class="section-title" id="join-title">วิธีเข้าร่วม VeloraCraft</h2>
    <div class="divider"></div>
    <div class="features-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr))">
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">1️⃣</span>
        <h3>เปิด Minecraft</h3>
        <p>เปิดเกม Minecraft ไม่ว่าจะเป็น Java Edition (PC) หรือ Bedrock Edition (PC, Mobile, Console)</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">2️⃣</span>
        <h3>เพิ่มเซิร์ฟเวอร์</h3>
        <p>ไปที่ Multiplayer &rarr; Add Server แล้วใส่ IP ตามแพลตฟอร์มของคุณ (Java หรือ Bedrock)</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">3️⃣</span>
        <h3>เข้าร่วมและสนุก!</h3>
        <p>คลิก Join Server แล้วเริ่มผจญภัยใน VeloraCraft ได้เลย ฟรี! ไม่มีค่าใช้จ่าย</p>
      </div>
      <div class="feat-card">
        <span class="feat-icon" aria-hidden="true">❓</span>
        <h3>มีปัญหา?</h3>
        <p>ติดต่อทีมงานผ่าน <a href="support.php" style="color:var(--purple-glow)">Help &amp; Support</a> เราพร้อมช่วยเหลือทุกปัญหา</p>
      </div>
    </div>
  </section>

  <!-- CTA STAFF -->
  <section class="section" style="text-align:center; padding-top:0" aria-label="สมัครทีมงาน">
    <div class="feat-card" style="max-width:600px; margin: 0 auto; padding: 48px 40px;">
      <span class="feat-icon" style="font-size:3rem" aria-hidden="true">🌟</span>
      <h3 style="font-size:1.4rem; margin-bottom: 12px; color: var(--purple-light)">อยากร่วมเป็นทีมงาน?</h3>
      <p style="margin-bottom: 28px; color: var(--text-muted)">เราเปิดรับสมาชิกทีมงานที่มีใจรักการช่วยเหลือผู้เล่น<br>มาสร้างชุมชนที่ดีและน่าอยู่ไปด้วยกัน!</p>
      <a href="apply.php" class="btn-primary">✨ สมัครทีมงาน</a>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>