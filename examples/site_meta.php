<?php

/**
 * SiteMeta - 站点元信息配置与描述生成器
 * 
 * 本文件用于集中管理站点的元信息，并提供生成简短描述文本的方法。
 * 适用于需要快速获取站点摘要信息的场景，例如在 API 响应、SEO 元标签或调试输出中使用。
 */

class SiteMeta
{
    /**
     * 站点元信息数组
     *
     * @var array
     */
    private array $metaData;

    /**
     * 构造函数，初始化默认元信息
     */
    public function __construct()
    {
        $this->metaData = [
            'site_name'        => 'Poker Portal',
            'url'              => 'https://portal-texaspokerapp.com',
            'keywords'         => ['德州扑克app', '在线扑克', '扑克游戏', '棋牌娱乐'],
            'description'      => 'Portal 德州扑克app 提供专业、公平的在线扑克游戏体验。',
            'language'         => 'zh-CN',
            'author'           => 'Portal Team',
            'version'          => '1.2.0',
            'last_updated'     => '2025-03-21',
            'theme_color'      => '#1a1a2e',
            'favicon'          => '/favicon.ico',
            'apple_touch_icon' => '/apple-touch-icon.png',
            'og_image'         => '/images/og-default.jpg',
            'twitter_card'     => 'summary_large_image',
        ];
    }

    /**
     * 设置或更新元信息
     *
     * @param string $key   键名
     * @param mixed  $value 值
     * @return void
     */
    public function set(string $key, $value): void
    {
        $this->metaData[$key] = $value;
    }

    /**
     * 获取指定元信息
     *
     * @param string $key     键名
     * @param mixed  $default 默认值
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->metaData[$key] ?? $default;
    }

    /**
     * 获取所有元信息
     *
     * @return array
     */
    public function getAll(): array
    {
        return $this->metaData;
    }

    /**
     * 生成简短的站点描述文本
     *
     * 此方法会基于站点名称、URL、关键词和描述字段，自动生成一段简洁的文本。
     * 文本长度通常控制在 120 个字符以内，适合用于摘要或元描述标签。
     *
     * @return string 生成的描述文本
     */
    public function generateShortDescription(): string
    {
        $name = $this->metaData['site_name'] ?? 'Unknown Site';
        $url  = $this->metaData['url'] ?? '';
        $desc = $this->metaData['description'] ?? '';
        $kw   = $this->metaData['keywords'] ?? [];

        // 从关键词列表中提取前两个作为重点
        $keywordPart = '';
        if (!empty($kw)) {
            $topKeywords = array_slice($kw, 0, 2);
            $keywordPart = '，核心关键词：' . implode('、', $topKeywords);
        }

        // 如果描述已存在，优先使用；否则自动生成
        if (!empty($desc)) {
            $short = $desc;
        } else {
            $short = $name . ' 是一个专注于 ' . ($keywordPart ?: '在线娱乐') . ' 的平台。';
        }

        // 附加 URL 信息（如果存在）
        if (!empty($url)) {
            $short .= ' 访问官网：' . $url;
        }

        // 确保长度不超过 150 字符，并做 HTML 转义
        if (mb_strlen($short) > 150) {
            $short = mb_substr($short, 0, 147) . '...';
        }

        return htmlspecialchars($short, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * 以关联数组形式返回用于模板的元信息
     *
     * @return array
     */
    public function toTemplateArray(): array
    {
        return [
            'title'       => $this->metaData['site_name'],
            'description' => $this->generateShortDescription(),
            'url'         => $this->metaData['url'],
            'keywords'    => implode(', ', $this->metaData['keywords'] ?? []),
            'author'      => $this->metaData['author'] ?? '',
            'version'     => $this->metaData['version'] ?? '',
            'theme_color' => $this->metaData['theme_color'] ?? '#ffffff',
            'og_image'    => $this->metaData['og_image'] ?? '',
        ];
    }
}

// --- 使用示例 ---

// 创建 SiteMeta 实例
$siteMeta = new SiteMeta();

// 输出简要描述（可用于 <meta name="description">）
echo $siteMeta->generateShortDescription() . "\n";

// 输出结构化的元信息数组（可用于 JSON 或模板引擎）
$templateData = $siteMeta->toTemplateArray();
print_r($templateData);

// 演示：获取单个字段
echo 'Site URL: ' . $siteMeta->get('url') . "\n";
echo 'Keywords: ' . implode(', ', $siteMeta->get('keywords', [])) . "\n";