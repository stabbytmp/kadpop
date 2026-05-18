<article class="kadpop-method-index">
    <h1>$Title</h1>
    <div class="typography">$Content</div>

    <ul>
        <% loop $Methods %>
            <li><a href="$Top.Link('view')/$ID">$Title</a> <% if $ShortDescription %>— $ShortDescription<% end_if %></li>
        <% end_loop %>
    </ul>
</article>
