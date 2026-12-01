<section class="bt-card bt-card--w{$Width}">
	<h3 class="bt-card__title">$Title</h3>
	<% if $Description %><p class="bt-card__description">$Description</p><% end_if %>
	<% if $Rows.Count %>
		<% include BradTipper\\DashboardFramework\\CardRows Rows=$Rows %>
	<% else %>
		<p class="bt-card__empty">$EmptyMessage</p>
	<% end_if %>
</section>
