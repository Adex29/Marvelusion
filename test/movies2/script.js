<div id="target-element">
  <!-- Your content here -->
</div>

<script>
  var targetElement = document.getElementById("target-element");
  var beforeElement = document.createElement("span");
  beforeElement.classList.add("before-element");
  targetElement.insertBefore(beforeElement, targetElement.firstChild);
</script>

<style>
  .before-element {
    display: block;
    content: "";
    width: 100px;
    height: 100px;
    background-image: url('path/to/image.jpg');
  }
</style>
