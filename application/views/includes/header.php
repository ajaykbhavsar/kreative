<header class="main-header">
    	
    	
        <div class="header-upper">
        	<div class="outer-container">
            	<div class="clearfix">
                	
                	<div class="pull-left logo-box">
                    	<div class="logo"><a href="<? echo site_url('')?>"><img src="https://www.kreativemanufacturing.ca/images/menu-logo_03.png" alt="" title=""></a></div>
                    </div>
                   	
					<div class="nav-outer clearfix">
						 
                        <div class="mobile-nav-toggler"><img src="<? echo site_url('assets/images/menu.png')?>"/></div>						
						<nav class="main-menu navbar-expand-md">
							<div class="navbar-header">
								<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
								</button>
							</div>

							<div class="navbar-collapse collapse scroll-nav clearfix" id="navbarSupportedContent">
								<ul class="navigation clearfix">
									<li <? if ( $websitepagename=='') {?> class="current" <? }?>><a href="<? echo site_url('')?>">Home</a></li>
									<li <? if ( $websitepagename=='aboutus') {?> class="current" <? }?>><a href="<? echo site_url('/aboutus')?>">About Us</a></li>
									<li <? if ( $websitepagename=='closets') {?> class="current" <? }?>><a href="<? echo site_url('/closets')?>">Closets</a></li>
									<li <? if ( $websitepagename=='officefurniture') {?> class="current" <? }?>><a href="<? echo site_url('/officefurniture')?>">Office Furniture</a></li>
									<li <? if ( $websitepagename=='kitchen') {?> class="current" <? }?>><a href="<? echo site_url('/kitchen')?>">Kitchen</a></li>
									<li <? if ( $websitepagename=='wallpanel') {?> class="current" <? }?>><a href="<? echo site_url('/wallpanel')?>">Wall Panel</a></li>
									 
									<li <? if ( $websitepagename=='services') {?> class="current" <? }?>><a href="<? echo site_url('/services')?>">Services</a></li>
									<li <? if ( $websitepagename=='gallery') {?> class="current" <? }?>><a href="<? echo site_url('/gallery')?>">Gallery</a></li>									 
									<li <? if ( $websitepagename=='contactus') {?> class="current" <? }?>><a href="<? echo site_url('/contactus')?>">Contact Us</a></li>
								</ul>
							</div>
							
						</nav>
						 			
					</div>
                </div>
            </div>
        </div>  
        <div class="mobile-menu">
            <div class="backdrop"></div>
            <div class="close-btn">X</div>  
            <nav class="menu-box">
            	<div class="nav-logo"><a href="index.html"><img src="https://www.kreativemanufacturing.ca/images/menu-logo_03.png" alt="" title=""></a></div>
                
                <ul class="navigation clearfix"></ul>
            </nav>
        </div>

    </header>