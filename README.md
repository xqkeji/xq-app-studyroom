# xq-app-studyroom
新齐自习室预约模块包括教学楼管理、教室管理、信息反馈管理、学生信息管理、公告管理等功能。

## 发布与 CHANGELOG

- 发布走 `bin/release.sh`（开发工具，不参与包运行）：按提交记录生成 `CHANGELOG.md` 的版本段落 -> 提交 -> 打标签 -> 推送。不带参数即在最近标签上 patch +1（沿用它的 v 前缀写法）；`--dry-run` 只打印段落，`--regen` 按全部历史标签重建整份文件。
- git 没有 pre-tag 钩子，能在建标签前中止的只有 reference-transaction（git>=2.34）。`.githooks/reference-transaction` 用的就是它：手工 `git tag <版本号>` 时，被标提交的 `CHANGELOG.md` 里找不到对应的 `## <版本号>` 段落就拒绝建标签，并提示改跑 `bin/release.sh <版本号>`。脚本首次运行会自动 `git config core.hooksPath .githooks`。
- 提交标题的头一句就是 changelog 正文，写成「主题：做了什么；为什么」，`feat`/`fix`/`docs` 这类前缀会自动分组。

## 许可协议（双重授权）

本项目采用**双重授权**模式，您可任选其一：

1. **开源免费授权**：将本项目（含您基于本项目开发的用户代码）以
   [AGPL-3.0-only](https://www.gnu.org/licenses/agpl-3.0.html) 条款公开发布，
   即通过网络提供服务时也向用户提供相应源码，即可**免费使用**，无需购买商业授权。
2. **商业授权**：若您的代码**未**以 [OSI 认证的开源许可证](https://opensource.org/licenses) 开源
   （例如闭源商业软件、SaaS/云服务、嵌入式产品、内部工具等任意场景），
   则必须事先与授权方签署《商业许可协议》并支付费用后方可使用。

> 开源授权的完整条款以仓库根目录的 [LICENSE](./LICENSE)（AGPL-3.0 全文）为准；
> 商业授权的范围、期限与费用以双方签署的《商业许可协议》为准。

## 如何获取商业授权

如需商业授权，请联系开发者（xqkeji）洽询授权范围、期限与费用。官网：https://xqkeji.cn/

> **提示：** 本项目运行所依赖的 `php-xqkeji`（新齐低代码开发框架的 PHP 扩展）为**闭源程序**，
> 不在本项目 AGPL-3.0 授权范围内，使用它须遵循该扩展自身的许可条款（同样采用双重授权，详见其仓库 README）。
