<?php
$url   = rawurlencode( get_the_permalink() );
$title = rawurlencode( get_the_title() );
?>
<div class="share-enjoy-box">
	<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>"
	   target="_blank" class="link-share" rel="noopener">
		<img alt="Facebook"
			 src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAgAAAARBAMAAAAS+PDrAAAALVBMVEVMaXGnp6eqqqqrq6uqqqqrq6urq6upqamqqqqqqqqqqqqqqqqqqqqqqqqqqqprHeDTAAAADnRSTlMAIDBAYHB/gJ+vv8DQ4Owe5xgAAAAySURBVHjaY2CQfPeKgeHcu9cMTO/ebmdgfveAAUJUvHuWwvDu3bvnEML03WNDJFm8BACeTiWg1OmIxwAAAABJRU5ErkJggg==">
	</a>
	<a href="https://twitter.com/share?text=<?php echo $title; ?>&amp;url=<?php echo $url; ?>"
	   target="_blank" class="link-share" rel="noopener">
		<img alt="Twitter"
			 src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAAOCAMAAAD+MweGAAAASFBMVEVMaXGvr6+np6eqqqqrq6upqamqqqqrq6upqampqamqqqqqqqqrq6uqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqpZU2EUAAAAF3RSTlMAECAwQFBgcICPkJ+gr7C/wM/Q3+Dv8GUxEv4AAABwSURBVHjaTc9ZFsAQDAXQF0PnVmmx/502hFP5wfViAAhS1menaQK0J4FcyxJMfkyRu0IMBMXjziaRtzQcdc+J3AzG56EuFkqjzCihkVS9d4s87ceI/BHdXruEBgtaqVPgkKVZ2/XJ9oTeuClcU//xB/sJC/zGNrJLAAAAAElFTkSuQmCC">
	</a>
	<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $url; ?>&amp;title=<?php echo $title; ?>"
	   target="_blank" class="link-share" rel="noopener">
		<img alt="LinkedIn"
			 src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABMAAAARCAMAAAAIRmf1AAAAQlBMVEVMaXGvr6+np6eqqqqrq6upqamqqqqqqqqrq6urq6upqampqamqqqqrq6uqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq+Y5zSAAAAFXRSTlMAECAwQF9gb3B/gI+QoLC/wN/g7/A42Fy2AAAAVElEQVQoz73IOxKAIBAFwQeunwVREOf+VzWljIzssGWNrJcbsA9nF7s+MHeXFnePYc15DpISIFVg6wAtjtcB4ByPkirANFyRdAHbcCbpANLr0l/3AKcxDIk8bwXAAAAAAElFTkSuQmCC">
	</a>
</div>
