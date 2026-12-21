<?php
declare(strict_types=1);
namespace Kashida\BranchLocator\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

class Footer {
    public static function render(): void {
        ?>
        <footer class="bl-admin-footer">
            <a class="bl-admin-footer-mark" href="https://kashida.ly/" target="_blank" rel="noopener noreferrer" aria-label="Kashida Media Services">
                <img src="<?php echo esc_url( KASHIDA_BRANCH_LOCATOR_ASSETS_URL . 'images/kashida-mark.svg' ); ?>" width="22" height="22" alt="">
            </a>
            <span><a href="https://kashida.ly/" target="_blank" rel="noopener noreferrer">Kashida Media Services</a></span>
            <span class="bl-admin-footer-by"><?php esc_html_e( 'by', 'kashida-branch-locator' ); ?></span>
            <a href="https://www.behance.net/Mrwan_elgobee" target="_blank" rel="noopener noreferrer">Mrwan elGobee</a>
        </footer>
        <?php
    }
}
