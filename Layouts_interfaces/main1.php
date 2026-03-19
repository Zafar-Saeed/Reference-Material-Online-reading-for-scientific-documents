<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link type="text/css" href="css/ui-lightness/jquery-ui-1.7.2.custom.css" rel="Stylesheet" />	
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.7.2.custom.min.js"></script>
<link rel="stylesheet" href="css/jquery.tooltip.css" />
<link rel="stylesheet" href="css/screen.css" />
<script src="js/jquery.bgiframe.js" type="text/javascript"></script>
<script src="js/jquery.dimensions.js" type="text/javascript"></script>
<script src="js/jquery.tooltip.js" type="text/javascript"></script>
<script type="text/javascript">
$(function() {
$('#set1 *').tooltip();

$("#foottip a").tooltip({
	bodyHandler: function() {
		return $($(this).attr("href")).html();
	},
	showURL: false
});

$('#tonus').tooltip({
	delay: 0,
	showURL: false,
	bodyHandler: function() {
		return $("<img/>").attr("src", this.src);
	}
});

$('#yahoo a').tooltip({
	track: true,
	delay: 0,
	showURL: false,
	showBody: " - ",
	fade: 250
});

$("select").tooltip({
	left: 25
});

$("map > area").tooltip({ positionLeft: true });

$("#fancy, #fancy2").tooltip({
	track: true,
	delay: 0,
	showURL: false,
	fixPNG: true,
	showBody: " - ",
	extraClass: "pretty fancy",
	top: -15,
	left: 5
});

$('#pretty').tooltip({
	track: true,
	delay: 0,
	showURL: false,
	showBody: " - ",
	extraClass: "pretty",
	fixPNG: true,
	left: -120
});

$('#right a').tooltip({
	track: true,
	delay: 0,
	showURL: false,
	extraClass: "right"
});
$('#right2 a').tooltip({ showURL: false, positionLeft: true });

$("#block").click($.tooltip.block);

});
</script>
<script src="js/chili-1.7.pack.js" type="text/javascript"></script>
<style type="text/css">
	#resizable { width: 800px; height:10px; padding: 5px; }
	#resizable h3 { text-align: center; margin: 0; }
	#accordion h3 { text-align: left; margin: 0; font-size:14px; }
	</style>
	<script type="text/javascript">
	$(function() {
		$("#resizable").resizable({
			maxWidth: 800,
			minHeight: 10,
			minWidth: 800

		});
	});
	$(function() {
		$("#resizable2").resizable({
			maxWidth: 800,
			minHeight: 10,
			minWidth: 800

		});
	});
	</script>
<script type="text/javascript">
	$(function() {
		$("#accordion").accordion({ collapsible: true });
		//$("#accordion").accordion('activate',1);
		$("#accordion").accordion('activate',true);
		//$("#accordion").accordion('');
	});
	</script>
	
	<style type="text/css">
		
		
		
		#effect h3 { margin: 0; padding: 0.4em; text-align: center; }
		
	</style>
	<script type="text/javascript">
	$(function() {

		//run the currently selected effect
		function runEffect(){
			//get effect type from 
						$('#first').hide('slow');
			var selectedEffect = $('#effectTypes').val();
			
			//most effect types need no options passed by default
			var options = {};
			//check if it's scale, transfer, or size - they need options explicitly set
			if(selectedEffect == 'scale'){  options = {percent: 100}; }
			else if(selectedEffect == 'transfer'){ options = { to: "#button", className: 'ui-effects-transfer' }; }
			else if(selectedEffect == 'size'){ options = { to: {width: 280,height: 185} }; }
			
			//run the effect
			$("#effect").show(selectedEffect,options,500,callback);
		};
		
		//callback function to bring a hidden box back
		function callback(){
			$('#first').hide();
		};
		
		//set effect from select menu value
		$("#button").click(function() {
			runEffect();
			return false;
		});
		
		$("#effect").hide();
	});
	</script>





<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<div class="demo">
<div id="accordion" style="width:812px">
	<h3><a href="#">1.ABSTRACT</a></h3>	
    <div id="resizable" class="ui-widget-content" style="overflow:hidden; font:Arial, Helvetica, sans-serif; font-size:12px; height:10px">
	<div id="first">A major component of sense-making is organizing—grouping, labeling, and summarizing—the data at hand in order to form a useful mental model, a necessary precursor to identifying missing information and to reasoning about the data.<a href="#" id="button" class="ui-state-default ui-corner-all" style="border:none; text-decoration:none">(...)</a></div> <div class="toggler"><div id="effect" class="ui-widget-content ui-corner-all" style="border:none">A major component of sense-making is organizing—grouping, labeling, and summarizing—the data at hand in order to form a useful mental model, a necessary precursor to identifying missing information and to reasoning about the data. Previous work has shown the Scatter/Gather model to be useful in exploratory activities that occur when users encounter unknown document collections. However, the topic structure communicated by Scatter/Gather is closely tied to the behavior of the underlying clustering algorithm; this structure may not reflect the mental model most applicable to the information need. In this paper we describe the initial design of a mixed-initiative information structuring tool that leverages aspects of the well-studied Scatter/Gather model but permits the user to impose their own desired structure when necessary.
	</div>
</div></div>
<h3><a href="#"> 2.INTRODUCTION</a></h3>
	 <div id="resizable2" class="ui-widget-content" style="overflow:hidden; font:Arial, Helvetica, sans-serif; font-size:12px; height:100px">
	   <p><fieldset id="foottip">Given the enormous growth rate of information available from the
	     Web and other sources, many authors have argued that the
	     primary challenge for users changes from finding information to
	     making sense of it. A typical information access tool provides a
	     simple interaction model where the user enters a query and the
	     engine returns results composed of title, snippet, and URL. This is
	     sufficient for retrieving specific information, but not for building
	     a holistic understanding of the information space. In the case of
	     clustering search engines or Scatter/Gather <a href="#footnote" style="text-decoration:none; color:#0000FF">[1]</a>.
		<div id="footnote" style="display:none; width:100px; height:100px"> <strong>Author: </strong>D. Cutting, D. Karger, J. Pedersen, and J. Tukey.<br />
<strong> Title:</strong>“Scatter/Gather: A Cluster-based Approach to Browsing
Large Document Collections”.<br /> Proc. Of 15th SIGIR (1992).</div>, the system  automatically imposes additional hierarchical structure on the
	     search results. In Scatter/Gather, in particular, this additional
	     structure has been shown to aid the development of a user’s
	     mental model [3]. However, this structure is directly determined
	     by the underlying clustering algorithm. We believe that this is not
	     sufficient.</fieldset>	     </p>
	   <p>In this paper, we consider the general scenario of a user given a
	     collection of documents which must be collectively understood
	     and navigated. Specific examples of such scenarios are: a finance
	     analyst identifying emerging trends from a collection of news
	     stories or an intelligence analyst assessing the consistency of
	     newly discovered information with an existing corpus of accepted
	     knowledge.
	     To effectively work with large document collections, the user
	     must create a mental model of the contents of and relationships
	     between elements of the collection. This organization is often task
	     specific and it may encode significant domain knowledge. For
	     this reason we believe it is helpful to explore tools that help users
	     impose their own structure on the document collection while still
	     enabling well-understood exploration techniques.
	     Our approach is an extension to the Scatter/Gather model in
	     which the hierarchy of clusters is explicitly exposed to the user.
	     We provide a small set of tools which allow the user to directly
	     change the generated hierarchy. We further allow the user to add
	     notes to the hierarchy and to incorporate automatically generated
	     summaries into the hierarchy.	     </p>
	   <p>The main contributions of our research are:
	     </p>
	   <ul>
	     <li> the extension of Scatter/Gather to explicitly reveal the
	       hierarchical structure being created, </li>
	     <li> a small set of tools which allow users to modify the
	       created structure, </li>
	     <li>and, support for including user-created notes and
	       summaries directly in the hierarchy. </li>
       </ul>
    </div>
	<h3><a href="#">3.BACKGROUND</a></h3>
	<div>
		<p>
		Sed non urna. Donec et ante. Phasellus eu ligula. Vestibulum sit amet
		purus. Vivamus hendrerit, dolor at aliquet laoreet, mauris turpis porttitor
		velit, faucibus interdum tellus libero ac justo. Vivamus non quam. In
		suscipit faucibus urna.
		</p>
	</div>
</div>

</div><!-- End demo -->

<div class="demo">



<select name="effects" id="effectTypes" style="display:none">
	<option value="blind">Blind</option>
	
</select>


</div><!-- End demo -->

<div style="display: none;" class="demo-description">

<p>Click the button above to preview the effect.</p>

</div><!-- End demo-description -->
</body>
</html>
