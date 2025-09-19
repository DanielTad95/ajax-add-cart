<?php get_header(); ?>

<!-- MAIN CONTAINER -->
<div class="main-layout">
    
    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">
        <nav class="sidebar__nav">
            
            <!-- Promotions Group -->
            <div class="sidebar__nav-group">
                <div class="sidebar__nav-header">PROMOTIONS</div>
            </div>
            
            <!-- Casino Group -->   
            <div class="sidebar__nav-group">
                <a href="#" class="sidebar__nav-item">CASINO</a>
                <a href="#" class="sidebar__nav-item">LIVE CASINO</a>
                <a href="#" class="sidebar__nav-item">JACKPOTS</a>
            </div>
            
            <!-- Sports Group -->
            <div class="sidebar__nav-group">
                <a href="#" class="sidebar__nav-item">PARIS SPORTIFS</a>
                <a href="#" class="sidebar__nav-item">PARIS LIVE</a>
                <a href="#" class="sidebar__nav-item">SPORTS VIRTUELS</a>
            </div>
            
            <!-- Other Group -->
            <div class="sidebar__nav-group">
                <a href="#" class="sidebar__nav-item">DÉFIS</a>
                <a href="#" class="sidebar__nav-item">TOURNOIS</a>
                <a href="#" class="sidebar__nav-item">BONUS CRAB</a>
                <a href="#" class="sidebar__nav-item">BOUTIQUE</a>
                <a href="#" class="sidebar__nav-item">NIVEAUX VIP</a>
            </div>
            
            <!-- Bottom Links -->
            <div class="sidebar__footer">
                <a href="#" class="sidebar__footer-link">Français</a>
                <a href="#" class="sidebar__footer-link">Centre d'aide</a>
            </div>
            
        </nav>
    </aside>
    
    <!-- MAIN CONTENT -->
    <main class="main-content">

<!-- PROMO BANNER BLOCK -->
<section class="promo-banner">
    <div class="swiper promo-banner__swiper">
        <div class="swiper-wrapper">
            
            <!-- Slide 1 -->
            <div class="swiper-slide">
                <div class="promo-banner__slide" style="background-image: url('<?php echo get_uploads_url(); ?>/2025/09/banner.png');">
                    <div class="container">
                        <div class="promo-banner__content">
                            <p class="promo-banner__subtitle">Bonus de bienvenue du casino</p>
                            <h1 class="promo-banner__title">100% jusqu'à €500 + 200 FS</h1>
                            <div class="promo-banner__text-with-mask">S'INSCRIRE <br> MAINTENANT</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="swiper-slide">
                <div class="promo-banner__slide" style="background-image: url('<?php echo get_uploads_url(); ?>/2025/09/banner.png');">
                    <div class="container">
                        <div class="promo-banner__content">
                            <p class="promo-banner__subtitle">Offre spéciale casino</p>
                            <h1 class="promo-banner__title">200% jusqu'à €1000 + 100 FS</h1>
                            <div class="promo-banner__text-with-mask">JOUER <br>MAINTENANT</div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
        
        <!-- Navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<!-- PROVIDERS PANEL BLOCK -->
<section class="providers-panel">
    <div class="container">
        <!-- Background image -->
        <div class="providers-background">
            <img src="<?php echo get_uploads_url(); ?>/2025/09/categories.webp" alt="Categories Background" class="providers-bg-image">
        </div>
        
        <!-- Container with title and slider -->
        <div class="providers-layout">
            <!-- FOURNISSEURS title on the left -->
            <div class="providers-title">   
                FOURNISSEURS
            </div>
            
            <!-- Slider on the right -->
            <div class="providers-slider swiper">
                <div class="swiper-wrapper">
                
                <!-- Slide 1: TOP -->
                <div class="swiper-slide">
                    <div class="provider-tab active" data-provider="top">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Top.png" alt="TOP" class="provider-icon">
                        <span class="provider-text">TOP</span>
                    </div>
                </div>
                
                <!-- Slide 2: NOUVEAU -->
                <div class="swiper-slide">
                    <div class="provider-tab" data-provider="nouveau">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Nouveau.png" alt="NOUVEAU" class="provider-icon">
                        <span class="provider-text">NOUVEAU</span>
                    </div>
                </div>
                
                <!-- Slide 3: POPULAIRE -->
                <div class="swiper-slide">
                    <div class="provider-tab" data-provider="populaire">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Populaire.png" alt="POPULAIRE" class="provider-icon">
                        <span class="provider-text">POPULAIRE</span>
                    </div>
                </div>
                
                <!-- Slide 4: EXCLUSIF -->
                <div class="swiper-slide">
                    <div class="provider-tab" data-provider="exclusif">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Exclusif.png" alt="EXCLUSIF" class="provider-icon">
                        <span class="provider-text">EXCLUSIF</span>
                    </div>
                </div>
                
                <!-- Slide 5: ROULETTE -->
                <div class="swiper-slide">
                    <div class="provider-tab" data-provider="roulette">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Roulette.png" alt="ROULETTE" class="provider-icon">
                        <span class="provider-text">ROULETTE</span>
                    </div>
                </div>
                
                <!-- Slide 6: GAME SHOWS -->
                <div class="swiper-slide">
                    <div class="provider-tab" data-provider="game-shows">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Game-Shows.png" alt="GAME SHOWS" class="provider-icon">
                        <span class="provider-text">GAME SHOWS</span>
                    </div>
                </div>
                
                <!-- Slide 7: BLACKJACK -->
                <div class="swiper-slide">
                    <div class="provider-tab" data-provider="blackjack">
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/Blackjack.png" alt="BLACKJACK" class="provider-icon">
                        <span class="provider-text">BLACKJACK</span>
                    </div>
                </div>
                
            </div>
        </div>
        </div>
    </div>
</section>

<!-- ADD SLOT FORM -->
<section class="add-slot-section">
    <div class="container">
        <div class="add-slot-form">
            <h3>Add New Slot</h3>
            <form id="addSlotForm" enctype="multipart/form-data">
                <div class="form-group">
                    <input type="text" id="slotName" name="slot_name" placeholder="Enter slot name" required>
                </div>
                <div class="form-group file-upload-group">
                    <label for="slotImage" class="file-upload-label">
                        <span class="file-upload-text">Choose Slot Image</span>
                        <input type="file" id="slotImage" name="slot_image" accept="image/*" required>
                    </label>
                    <div id="imagePreview" class="image-preview" style="display: none;">
                        <img id="previewImg" src="" alt="Preview">
                        <button type="button" id="removeImage" class="remove-image">×</button>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit">Add Slot</button>
                </div>
                <div id="formMessage" class="form-message"></div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: TOP GAMES -->
<section class="games-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">TOP</h2>
            <a href="#" class="view-all">VOIR TOUS</a>
        </div>
        
        <!-- Swiper Slider for games -->
        <div class="swiper games-section__swiper">
            <div class="swiper-wrapper">
                
                <?php
                // Get all slots from database
                $slots_query = new WP_Query(array(
                    'post_type' => 'slot',
                    'posts_per_page' => -1,
                    'post_status' => 'publish'
                ));
                
                $slot_counter = 1;
                $badges = array('NOUVEAU', 'POPULAIRE', 'TOP', 'EXCLUSIF');
                
                if ($slots_query->have_posts()) :
                    while ($slots_query->have_posts()) : $slots_query->the_post();
                        $badge = $badges[($slot_counter - 1) % count($badges)];
                ?>
                
                <!-- Dynamic Slot Card <?php echo $slot_counter; ?> -->
                <div class="swiper-slide">
                    <div class="games-section__card">
                        <div class="games-section__badge"><?php echo $badge; ?></div>
                        <div class="games-section__image">
                            <?php 
                            if (has_post_thumbnail()) {
                                $post_id = get_the_ID();
                                $thumbnail_id = get_post_thumbnail_id($post_id);
                                $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                
                                if (empty($alt_text)) {
                                    $alt_text = get_the_title();
                                }
                                
                                the_post_thumbnail('medium', array('class' => 'games-section__logo', 'alt' => $alt_text));
                            } else {
                                // Fallback to Lucky Penny if no featured image
                                echo '<img src="' . get_uploads_url() . '/2025/09/Lucky Penny.png" alt="' . get_the_title() . '" class="games-section__logo">';
                            }
                            ?>
                        </div>
                        <img src="<?php echo get_uploads_url(); ?>/2025/09/number.png" alt="<?php echo $slot_counter; ?>" class="games-section__number">
                        <button class="delete-slot" onclick="deleteSlot(<?php echo get_the_ID(); ?>)">×</button>
                    </div>
                </div>
                
                <?php
                        $slot_counter++;
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <!-- No slots message -->
                    <div class="swiper-slide">
                        <div class="games-section__card">
                            <div class="games-section__image">
                                <div class="no-slots-message">
                                    <p>No slots available.</p>
                                    <p>Add slots through WordPress admin panel:</p>
                                    <p><strong>Dashboard → Slots → Add New</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                

                
            </div>
            
            <!-- Navigation -->
            <div class="swiper-button-next games-section__nav-next">›</div>
            <div class="swiper-button-prev games-section__nav-prev">‹</div>
        </div>
    </div>
</section>

    </main>
    
</div>
<!-- End of main container -->

<?php get_footer(); ?>