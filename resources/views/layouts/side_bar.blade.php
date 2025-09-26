<div id="sidebar" class="app-sidebar">
			<!-- BEGIN scrollbar -->
			<div class="app-sidebar-content" data-scrollbar="true" data-height="100%">
				<!-- BEGIN menu -->
				<div class="menu">
					<div class="menu-header">Navigation</div>
					<div class="menu-item">
						<a href="{{route('list_products')}}" class="menu-link">
							<span class="menu-icon"><i class="bi bi-cpu"></i></span>
							<span class="menu-text">products</span>
						</a>
					</div>
					<div class="menu-item">
						<a href="{{route('add')}}" class="menu-link">
							<span class="menu-icon"><i class="bi bi-bar-chart"></i></span>
							<span class="menu-text">Add Products</span>
						</a>
					</div>

					<div class="menu-item has-sub">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="bi bi-envelope"></i>
							</span>
							<span class="menu-text">Customers</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item">
								<a href="{{route('listCustomer')}}" class="menu-link">
									<span class="menu-text">List</span>
								</a>
							</div>
							<div class="menu-item">
								<a href="{{route('add_customer')}}" class="menu-link">
									<span class="menu-text">Add</span>
								</a>
							</div>
							
						</div>
					</div>
					
					<div class="menu-item has-sub">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="bi bi-envelope"></i>
							</span>
							<span class="menu-text">Billing</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item">
								<a href="{{route('billProducts')}}" class="menu-link">
									<span class="menu-text">add</span>
								</a>
							</div>
							<div class="menu-item">
								<a href="{{route('getInvoiceSummary')}}" class="menu-link">
									<span class="menu-text">Invoice</span>
								</a>
							</div>
							<!--
							<div class="menu-item">
								<a href="email_detail.html" class="menu-link">
									<span class="menu-text">Detail</span>
								</a>
							</div> -->
						</div>
					</div>
					<div class="menu-header">Components</div>
					<div class="menu-item">
						<a href="" class="menu-link">
							<span class="menu-icon"><i class="bi bi-columns-gap"></i></span>
							<span class="menu-text">Widgets</span>
						</a>
					</div>
				
				
				</div>
				<!-- END menu -->
				
			</div>
			<!-- END scrollbar -->
		</div>