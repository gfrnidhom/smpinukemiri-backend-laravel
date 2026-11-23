<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="2.0"
                xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
                xmlns:sitemap="http://www.sitemaps.org/schemas/sitemap/0.9"
                xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <xsl:output method="html" version="1.0" encoding="UTF-8" indent="yes"/>
    <xsl:template match="/">
        <html lang="id">
            <head>
                <title>XML Sitemap — SMP Islam Nurul Ulum Kemiri</title>
                <meta charset="UTF-8"/>
                <meta name="viewport" content="width=device-width, initial-scale=1"/>
                <style>
                    :root {
                        --bg: #eef3f8;
                        --primary: #046c38;
                        --accent: #f59e0b;
                        --ink: #0b1220;
                        --muted: #526074;
                    }
                    * { box-sizing: border-box; }
                    body {
                        margin: 0;
                        font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
                        color: var(--ink);
                        background:
                            radial-gradient(ellipse 75% 50% at 12% 0%, rgba(167, 243, 208, 0.5) 0%, transparent 60%),
                            radial-gradient(ellipse 65% 50% at 88% 10%, rgba(186, 230, 253, 0.5) 0%, transparent 58%),
                            linear-gradient(160deg, #eff6f5 0%, #eef2f9 55%, #f6f4ef 100%);
                        min-height: 100vh;
                        padding: 28px 20px 56px;
                        -webkit-font-smoothing: antialiased;
                    }
                    .wrap {
                        max-width: 1120px;
                        margin: 0 auto;
                    }
                    .hero {
                        background: linear-gradient(145deg, rgba(3, 44, 24, 0.90) 0%, rgba(4, 86, 46, 0.84) 55%, rgba(6, 76, 56, 0.92) 100%);
                        color: #fff;
                        border-radius: 28px;
                        padding: 36px 32px;
                        border: 1px solid rgba(255, 255, 255, 0.24);
                        box-shadow: 0 24px 54px -16px rgba(2, 44, 22, 0.34);
                        margin-bottom: 24px;
                    }
                    .pill {
                        display: inline-block;
                        padding: 5px 14px;
                        border-radius: 999px;
                        background: rgba(255, 255, 255, 0.16);
                        border: 1px solid rgba(255, 255, 255, 0.28);
                        font-size: 12px;
                        font-weight: 700;
                        letter-spacing: 0.05em;
                        text-transform: uppercase;
                        margin-bottom: 12px;
                    }
                    h1 {
                        margin: 0 0 8px;
                        font-size: clamp(1.5rem, 3vw, 2.15rem);
                        letter-spacing: -0.025em;
                    }
                    .hero p {
                        margin: 0;
                        color: rgba(255, 255, 255, 0.85);
                        font-size: 0.95rem;
                        line-height: 1.6;
                    }
                    .stats {
                        display: inline-flex;
                        gap: 12px;
                        margin-top: 18px;
                        flex-wrap: wrap;
                    }
                    .stat-chip {
                        padding: 6px 14px;
                        border-radius: 999px;
                        background: rgba(255, 255, 255, 0.14);
                        border: 1px solid rgba(255, 255, 255, 0.24);
                        font-size: 13px;
                        font-weight: 600;
                    }
                    .card {
                        background: linear-gradient(135deg, rgba(255, 255, 255, 0.84) 0%, rgba(255, 255, 255, 0.64) 100%);
                        backdrop-filter: blur(24px) saturate(185%);
                        -webkit-backdrop-filter: blur(24px) saturate(185%);
                        border: 1px solid rgba(255, 255, 255, 0.86);
                        border-radius: 24px;
                        box-shadow: 0 18px 44px -14px rgba(15, 23, 42, 0.12);
                        overflow: hidden;
                    }
                    .table-wrap {
                        overflow-x: auto;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        min-width: 640px;
                    }
                    th {
                        text-align: left;
                        font-size: 12px;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: var(--muted);
                        padding: 16px 20px;
                        background: rgba(255, 255, 255, 0.56);
                        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
                    }
                    td {
                        padding: 14px 20px;
                        font-size: 14px;
                        border-bottom: 1px solid rgba(15, 23, 42, 0.05);
                        vertical-align: middle;
                    }
                    tr:hover td {
                        background: rgba(16, 185, 129, 0.05);
                    }
                    a {
                        color: var(--primary);
                        text-decoration: none;
                        font-weight: 600;
                        word-break: break-all;
                    }
                    a:hover { text-decoration: underline; }
                    .badge {
                        display: inline-block;
                        padding: 3px 10px;
                        border-radius: 999px;
                        font-size: 12px;
                        font-weight: 700;
                        background: rgba(16, 185, 129, 0.14);
                        color: #065f46;
                        border: 1px solid rgba(16, 185, 129, 0.28);
                    }
                    .badge-img {
                        background: rgba(245, 158, 11, 0.15);
                        color: #92400e;
                        border-color: rgba(245, 158, 11, 0.30);
                    }
                    .muted { color: var(--muted); font-size: 13px; }
                </style>
            </head>
            <body>
                <div class="wrap">
                    <div class="hero">
                        <span class="pill">SEO &amp; Search Engine Index</span>
                        <h1>XML Sitemap — SMP Islam Nurul Ulum Kemiri</h1>
                        <p>Peta situs resmi untuk mesin pencari (Google, Bing, Yahoo) yang memuat seluruh halaman publik, berita, agenda, dan metadata gambar secara otomatis.</p>
                        <div class="stats">
                            <span class="stat-chip">Total URL: <xsl:value-of select="count(sitemap:urlset/sitemap:url)"/></span>
                            <span class="stat-chip">Total Gambar Terindeks: <xsl:value-of select="count(sitemap:urlset/sitemap:url/image:image)"/></span>
                        </div>
                    </div>
                    <div class="card">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>URL Halaman</th>
                                        <th>Gambar</th>
                                        <th>Prioritas</th>
                                        <th>Frekuensi</th>
                                        <th>Terakhir Diperbarui (UTC)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <xsl:for-each select="sitemap:urlset/sitemap:url">
                                        <tr>
                                            <td>
                                                <a href="{sitemap:loc}"><xsl:value-of select="sitemap:loc"/></a>
                                            </td>
                                            <td>
                                                <xsl:choose>
                                                    <xsl:when test="count(image:image) &gt; 0">
                                                        <span class="badge badge-img"><xsl:value-of select="count(image:image)"/> img</span>
                                                    </xsl:when>
                                                    <xsl:otherwise>
                                                        <span class="muted">—</span>
                                                    </xsl:otherwise>
                                                </xsl:choose>
                                            </td>
                                            <td><span class="badge"><xsl:value-of select="sitemap:priority"/></span></td>
                                            <td class="muted"><xsl:value-of select="sitemap:changefreq"/></td>
                                            <td class="muted"><xsl:value-of select="substring(sitemap:lastmod, 1, 10)"/></td>
                                        </tr>
                                    </xsl:for-each>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
